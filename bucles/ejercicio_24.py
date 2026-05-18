# 24. Calcular el promedio de un arreglo de números.

notas = [4.5, 3.8, 5.0, 2.5, 4.2]

if len(notas) > 0:
    suma = sum(notas)
    promedio = suma / len(notas)
    print(f"Notas: {notas}")
    print(f"El promedio de las notas es: {promedio:.2f}")
else:
    print("La lista está vacía.")
