# 8. Comparar tres números y mostrar cuál es el mayor y cuál es el menor.

try:
    n1 = float(input("Ingrese el primer número: "))
    n2 = float(input("Ingrese el segundo número: "))
    n3 = float(input("Ingrese el tercer número: "))

    mayor = max(n1, n2, n3)
    menor = min(n1, n2, n3)

    print(f"El número mayor es: {mayor}")
    print(f"El número menor es: {menor}")
except ValueError:
    print("Por favor, ingrese números válidos.")
