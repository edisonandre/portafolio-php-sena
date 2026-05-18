# 14. Mostrar únicamente los números pares del 1 al 50.

print("Números pares del 1 al 50:")
for i in range(1, 51):
    if i % 2 == 0:
        print(i, end=" ")
print() # Salto de línea al final
