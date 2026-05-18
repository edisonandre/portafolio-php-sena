# 10. Validar una contraseña fija y limitar el acceso si es incorrecta.

PASSWORD_SISTEMA = "secreto123"

password_usuario = input("Ingrese su contraseña para acceder: ")

if password_usuario == PASSWORD_SISTEMA:
    print("Acceso concedido. Bienvenido al sistema.")
else:
    print("Acceso denegado. Contraseña incorrecta.")
