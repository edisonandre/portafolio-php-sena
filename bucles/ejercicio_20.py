# 20. Crear un menú interactivo que se repita hasta que el usuario elija salir.

opcion = ""

while opcion != "3":
    print("\n--- MENÚ INTERACTIVO ---")
    print("1. Saludar")
    print("2. Ver fecha y hora")
    print("3. Salir")
    
    opcion = input("Elija una opción: ")
    
    if opcion == "1":
        print("¡Hola! Esperamos que tengas un gran día.")
    elif opcion == "2":
        import datetime
        print(f"La fecha y hora actual es: {datetime.datetime.now()}")
    elif opcion == "3":
        print("Saliendo del programa...")
    else:
        print("Opción no válida, intente de nuevo.")
