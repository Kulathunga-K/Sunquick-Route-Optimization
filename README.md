# Field Logistics Route Optimization System - Sunquick Lanka Pvt Ltd

## 🚀 System Architecture Overview
[cite_start]This application provides an elegant, decoupled single-page dashboard designed to compute optimal operational job travel paths for field workers starting from a central base depot[cite: 3, 4].
- [cite_start]**Backend API Infrastructure:** Structured PHP REST API implementing a Greedy Nearest Neighbor spatial heuristic to solve the Traveling Salesperson Problem (TSP) based on geographic coordinates[cite: 4, 10, 31].
- **Frontend Dashboard:** Built as a responsive interface communicating asynchronously via the JavaScript Fetch API.
- [cite_start]**Geographic Information Mapping:** Powered by the open-source Leaflet JS canvas engine to render real-world maps without external API key constraints[cite: 30].

---

## 🛠️ Assignment Expected Features Satisfied
1. [cite_start]**Algorithmic Pathing:** Sequentially measures straight-line distances using the Haversine formula to target the nearest unvisited location from the current position[cite: 22, 23].
2. [cite_start]**Duplicate Interception:** Implements strict array mutation filters (`array_splice`) to guarantee that nodes are visited exactly once and prevent circular processing loops[cite: 24].
3. [cite_start]**Estimated Travel Times:** Computes individual travel leg metrics, aggregating them cleanly into overall distance and duration statistics[cite: 29].

---

## 💻 Local Workspace Installation & Setup Instructions
[cite_start]To run this route optimization system locally on your computer, follow these setup requirements[cite: 37]:

1. [cite_start]**Prerequisites:** Ensure you have **XAMPP** (or WAMP/MAMP) installed with **Apache** running and **PHP 8.0 or higher** enabled[cite: 16].
2. [cite_start]**Download Project:** Clone or download this project's repository files[cite: 36].
3. [cite_start]**Directory Placement:** Copy the entire project folder and place it directly inside your local server's root web directory[cite: 37]:
   * **Path:** `C:/xampp/htdocs/Sunquick-Route-Optimization/`
4. **Launch Application:** Open any modern web browser and navigate directly to the interactive dashboard control panel:
   👉 http://localhost/Sunquick-Route-Optimization/index.php
5. [cite_start]**Run Unit Tests:** To execute the automated validation regression suites for extra credit, open a separate tab and access[cite: 33]:
   👉 http://localhost/Sunquick-Route-Optimization/test_optimizer.php

---

## 📄 REST API Documentation
[cite_start]The optimization core functions as an isolated backend REST API endpoint[cite: 10, 31].

### Optimize Route Endpoint
- **URL Endpoint:** `optimizer.php`
- **HTTP Method:** `GET`
- **Headers:** `Content-Type: application/json`
- **Query Parameters:** `nocache` (Optional timestamp string used to completely bypass browser caching mechanisms)

### Sample JSON Success Response
```json
{
  "status": "success",
  "start_point": {
    "name": "Sunquick Lanka Pvt Ltd (HQ)",
    "lat": 6.845,
    "lng": 80.0543
  },
  "total_distance": "48.15 KM",
  "total_duration": "96 Mins",
  "route": [
    {
      "name": "Homagama Distribution Node (Job #105)",
      "latitude": 6.8412,
      "longitude": 80.0035,
      "leg_distance": 5.62,
      "leg_time": 11
    },
    {
      "name": "Malabe Service Center (Job #103)",
      "latitude": 6.906,
      "longitude": 79.9696,
      "leg_distance": 8.12,
      "leg_time": 16
    }
  ]
}