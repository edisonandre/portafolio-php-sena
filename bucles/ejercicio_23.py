# 23. Buscar un elemento dentro de un arreglo y mostrar si existe o no.

frutas = ["manzana", "pera", "uva", "naranja", "mango"]
busqueda = input("¿Qué fruta desea buscar? ").lower()

if busqueda in frutas:
    print(f"¡Sí! La fruta '{busqueda}' se encuentra en la lista.")
else:
    print(f"Lo siento, '{busqueda}' no está en la lista.")
