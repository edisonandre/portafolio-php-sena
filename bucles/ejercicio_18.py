# 18. Sumar números ingresados hasta que la suma total supere 100.

suma_total = 0
print("Ingrese números para sumar. El programa se detendrá cuando la suma sea mayor a 100.")

while suma_total <= 100:
    try:
        numero = float(input(f"Suma actual: {suma_total}. Ingrese un número: "))
        suma_total += numero
    except ValueError:
        print("Entrada no válida.")

print(f"¡Hecho! La suma final es {suma_total}, que es mayor a 100.")
