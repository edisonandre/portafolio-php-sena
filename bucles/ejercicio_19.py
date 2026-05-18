# 19. Validar una contraseña y permitir intentos hasta que sea correcta.

CONTRASENA_CORRECTA = "python123"
intento = ""

print("Sistema de seguridad.")
while intento != CONTRASENA_CORRECTA:
    intento = input("Ingrese la contraseña: ")
    if intento != CONTRASENA_CORRECTA:
        print("Contraseña incorrecta. Intente de nuevo.")

print("¡Acceso concedido!")
