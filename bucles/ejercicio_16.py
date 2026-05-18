# 16. Solicitar números al usuario hasta que ingrese el número 0.

while True:
    try:
        numero = int(input("Ingrese un número (ingrese 0 para salir): "))
        if numero == 0:
            print("Saliendo...")
            break
        print(f"Ingresaste el número: {numero}")
    except ValueError:
        print("Entrada no válida. Por favor, ingrese un número.")
