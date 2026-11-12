#!/usr/bin/env bash
# Prueba de recorrido completo. Requiere el servidor en http://127.0.0.1:8081 y la base recién importada.
# Uso: bash pruebas/recorrido.sh
set -u
B=http://127.0.0.1:8081; J=$(mktemp)
tok(){ curl -s -b $J -c $J "$B/$1" | grep -o 'name="csrf" value="[^"]*"' | head -1 | sed 's/.*value="//;s/"//'; }
chk(){ if echo "$2" | grep -q "$3"; then echo "OK   $1"; else echo "FAIL $1"; fi; }
r=$(curl -s -o /dev/null -w '%{redirect_url}' $B/dashboard.php); chk "sin sesión redirige a login" "$r" login.php
T=$(tok login.php); r=$(curl -s -b $J -c $J -L -d "csrf=$T&usuario=admin&password=mala" $B/login.php); chk "contraseña incorrecta rechazada" "$r" "incorrectos"
T=$(tok login.php); r=$(curl -s -b $J -c $J -L -d "csrf=$T&usuario=admin&password=Admin123" $B/login.php); chk "login admin" "$r" "Bienvenido"
chk "panel muestra ocupadas" "$r" "1 / 7"
T=$(tok clientes.php); r=$(curl -s -b $J -c $J -L -d "csrf=$T&dni=30000009&nombres=Pedro&apellidos=Prueba&celular=944444444&correo=pedro@demo.local&direccion=x" "$B/clientes.php?volver=reserva"); chk "crear cliente y volver a reserva" "$r" "Nueva reserva"
CID=$(mysql -N ${MYSQL_ARGS:-} bdhotel -e "select id_cliente from clientes where fk_dni='30000009'")
T=$(tok clientes.php); r=$(curl -s -b $J -c $J -L -d "csrf=$T&dni=30000009&nombres=X&apellidos=Y" "$B/clientes.php"); chk "DNI duplicado rechazado" "$r" "Ya existe un cliente"
HID=$(mysql -N ${MYSQL_ARGS:-} bdhotel -e "select id_habitacion from habitaciones where numero_habitacion=401")
D1=$(date -d '+1 day' +%F); D3=$(date -d '+3 day' +%F)
T=$(tok "reservas.php?accion=nueva"); r=$(curl -s -b $J -c $J -L -d "csrf=$T&id_cliente=$CID&id_habitacion=$HID&fecha_inicio=$D1&fecha_salida=$D3&precio=" $B/reservas.php); chk "crear reserva (2 noches suite = 560)" "$r" "S/ 560.00"
RID=$(mysql -N ${MYSQL_ARGS:-} bdhotel -e "select max(id_reserva) from reservas")
T=$(tok "reservas.php?accion=nueva"); r=$(curl -s -b $J -c $J -L -d "csrf=$T&id_cliente=1&id_habitacion=$HID&fecha_inicio=$D1&fecha_salida=$D3&precio=" $B/reservas.php); chk "reserva cruzada rechazada" "$r" "ya está reservada"
T=$(tok "reservas.php?accion=nueva"); r=$(curl -s -b $J -c $J -L -d "csrf=$T&id_cliente=1&id_habitacion=$HID&fecha_inicio=$D3&fecha_salida=$D1&precio=" $B/reservas.php); chk "fechas invertidas rechazadas" "$r" "al menos un día"
T=$(tok reserva.php?id=$RID); r=$(curl -s -b $J -c $J -L -d "csrf=$T&op=checkin" "$B/reserva.php?id=$RID"); chk "check-in" "$r" "Check-in registrado"
chk "habitación ocupada tras check-in" "$(mysql -N ${MYSQL_ARGS:-} bdhotel -e "select fk_id_estado_habitacion from habitaciones where id_habitacion=$HID")" 2
T=$(tok reserva.php?id=$RID); r=$(curl -s -b $J -c $J -L -d "csrf=$T&op=checkout" "$B/reserva.php?id=$RID"); chk "check-out bloqueado con saldo" "$r" "saldo pendiente"
T=$(tok reserva.php?id=$RID); r=$(curl -s -b $J -c $J -L -d "csrf=$T&op=pago&monto=900&tipo=2" "$B/reserva.php?id=$RID"); chk "pago mayor al saldo rechazado" "$r" "no superar el saldo"
T=$(tok reserva.php?id=$RID); r=$(curl -s -b $J -c $J -L -d "csrf=$T&op=pago&monto=560&tipo=2&referencia=" "$B/reserva.php?id=$RID"); chk "pago registrado" "$r" "Pago de S/ 560.00 registrado"
T=$(tok reserva.php?id=$RID); r=$(curl -s -b $J -c $J -L -d "csrf=$T&op=checkout" "$B/reserva.php?id=$RID"); chk "check-out" "$r" "Check-out registrado"
chk "habitación disponible tras check-out" "$(mysql -N ${MYSQL_ARGS:-} bdhotel -e "select fk_id_estado_habitacion from habitaciones where id_habitacion=$HID")" 1
r=$(curl -s -b $J $B/pagos.php); chk "listado de pagos" "$r" "Pedro Prueba"
T=$(tok habitaciones.php); r=$(curl -s -b $J -c $J -L -d "csrf=$T&numero=501&descripcion=Nueva&tipo=2&estado=1" $B/habitaciones.php); chk "crear habitación" "$r" "Habitación creada"
r=$(curl -s -b $J "$B/habitaciones.php?q=501"); chk "buscar habitación" "$r" ">501<"
T=$(tok habitaciones.php); r=$(curl -s -b $J -c $J -L -d "csrf=$T&numero=501&descripcion=Otra&tipo=2&estado=1" $B/habitaciones.php); chk "número duplicado rechazado" "$r" "Ya existe la habitación"
T=$(tok usuarios.php); r=$(curl -s -b $J -c $J -L -d "csrf=$T&dni=40000001&nombres=Rosa&apellidos=Nueva&usuario=rosa&password=Rosa12345&rol=2" $B/usuarios.php); chk "crear usuario" "$r" "Usuario creado"
r=$(curl -s -b $J -c $J -L -d "csrf=malo&op=estado&id=2" $B/usuarios.php); chk "CSRF inválido bloqueado" "$r" "sesión expiró"
curl -s -b $J -c $J -o /dev/null $B/logout.php
J2=$(mktemp); J=$J2; T=$(tok login.php); r=$(curl -s -b $J -c $J -L -d "csrf=$T&usuario=rosa&password=Rosa12345" $B/login.php); chk "login usuario nuevo (recepcionista)" "$r" "Bienvenido"
chk "recepcionista no ve menú usuarios" "$(echo "$r" | grep -c usuarios.php)" "^0$"
r=$(curl -s -b $J -L $B/usuarios.php); chk "recepcionista bloqueado en usuarios" "$r" "Solo un administrador"
