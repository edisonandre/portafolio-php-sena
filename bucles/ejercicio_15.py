# 15. Crear un contador regresivo de 20 a 1 simulando un lanzamiento.
import time

print("Iniciando cuenta regresiva para el lanzamiento...")
for i in range(20, 0, -1):
    print(i)
    time.sleep(0.5) # Pausa de medio segundo para simular el tiempo

print("¡Despegue! 🚀")
