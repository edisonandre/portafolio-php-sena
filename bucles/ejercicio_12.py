# 12. Mostrar la tabla de multiplicar de un número ingresado por el usuario.

try:
    numero = int(input("Ingrese un número para ver su tabla de multiplicar: "))
    print(f"\nTabla del {numero}:")
    for i in range(1, 11):
        print(f"{numero} x {i} = {numero * i}")
except ValueError:
    print("Por favor, ingrese un número válido.")
