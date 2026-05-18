# 9. Calcular el promedio de 3 notas y mostrar si el estudiante aprueba, recupera o reprueba.

try:
    nota1 = float(input("Ingrese la nota 1: "))
    nota2 = float(input("Ingrese la nota 2: "))
    nota3 = float(input("Ingrese la nota 3: "))

    promedio = (nota1 + nota2 + nota3) / 3
    print(f"Su promedio es: {promedio:.2f}")

    if promedio >= 3.0:
        print("Resultado: APRUEBA")
    elif promedio >= 2.0:
        print("Resultado: RECUPERA")
    else:
        print("Resultado: REPRUEBA")
except ValueError:
    print("Por favor, ingrese notas válidas.")
