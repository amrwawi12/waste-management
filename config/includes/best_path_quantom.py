#مجرد تجربة للكوانتم وليس شيئ كامل
import numpy as np
from qiskit_algorithms import QAOA
from qiskit_algorithms.optimizers import COBYLA
from qiskit.primitives import Sampler
from qiskit_optimization import QuadraticProgram
from qiskit_optimization.algorithms import MinimumEigenOptimizer


locations = [
    {"id": 1, "lat": 31.9522, "lon": 35.2332},  
    {"id": 2, "lat": 32.2211, "lon": 35.2544}, 
    {"id": 3, "lat": 31.5326, "lon": 35.0998},  
    {"id": 4, "lat": 31.9038, "lon": 35.2034},  
]

n = len(locations)


def haversine(lat1, lon1, lat2, lon2):
    R = 6371
    dlat = np.radians(lat2 - lat1)
    dlon = np.radians(lon2 - lon1)
    a = np.sin(dlat/2)**2 + np.cos(np.radians(lat1)) \
        * np.cos(np.radians(lat2)) * np.sin(dlon/2)**2
    return 2 * R * np.arctan2(np.sqrt(a), np.sqrt(1-a))

dist = np.zeros((n, n))
for i in range(n):
    for j in range(n):
        if i != j:
            dist[i][j] = haversine(
                locations[i]["lat"], locations[i]["lon"],
                locations[j]["lat"], locations[j]["lon"]
            )


qp = QuadraticProgram()

for i in range(n):
    for j in range(n):
        qp.binary_var(f"x_{i}_{j}")

penalty = 1000
linear, quadratic = {}, {}

for i in range(n):
    for j in range(n):
        if i != j:
            for k in range(n):
                quadratic[(f"x_{i}_{k}", f"x_{j}_{(k+1)%n}")] = dist[i][j]

for i in range(n):
    for j in range(n):
        linear[f"x_{i}_{j}"] = -penalty
        for k in range(n):
            if j != k:
                quadratic[(f"x_{i}_{j}", f"x_{i}_{k}")] = penalty

for j in range(n):
    for i in range(n):
        for k in range(n):
            if i != k:
                quadratic[(f"x_{i}_{j}", f"x_{k}_{j}")] = penalty

qp.minimize(linear=linear, quadratic=quadratic)


qaoa = QAOA(
    sampler=Sampler(),
    optimizer=COBYLA(),
    reps=2
)

solver = MinimumEigenOptimizer(qaoa)
result = solver.solve(qp)


route = [-1] * n
for var, val in result.variables_dict.items():
    if val > 0.5:
        _, i, j = var.split("_")
        route[int(j)] = int(i)

total_distance = sum(
    dist[route[i]][route[(i+1)%n]] for i in range(n)
)


print("⚛️ Quantum Optimized Route:")
print(" → ".join(f"#{locations[i]['id']}" for i in route))
print(f"📏 Total Distance: {total_distance:.2f} km")
