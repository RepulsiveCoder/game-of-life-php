# 🧬 Conway’s Game of Life (PHP CLI)

![Conway’s Game of Life Screenshot](screens/gof-step-2.png)

**Version:** 1.0.0.1

**Author:** Abdullah Ibne Alam

**Date:** November 19, 2014

**Language:** PHP (CLI Mode)

---

## ⚙️ Overview

**Conway’s Game of Life** is a zero-player cellular automaton devised by mathematician **John Conway**.
Each cell in a grid evolves based on a set of simple rules - resulting in surprisingly complex, lifelike behavior.

This project is a **pure PHP console implementation** of the Game of Life.
It runs directly in the command-line interface, displaying evolving generations using ASCII visuals.

---

## 🧩 Features

- 💻 **Runs in PHP CLI mode** - no web server needed
- ⚙️ Adjustable parameters:
  - Number of **iterations**
  - **Delay** (seconds between generations)
  - Grid **rows** and **columns**
- 🔲 **ASCII visualization** of live (`[+]`) and dead (`[ ]`) cells
- 🧠 Clean, readable PHP code ideal for learning cellular automata logic

---

## 🚀 Usage

> Must be run in **Command Line Interface (CLI)** mode.

### 🖥️ Command Syntax

```bash
php index.php [iterations] [delay_in_seconds] [rows] [cols]
```


### Sample Output
```
[ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][+][ ][ ][+]
[ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][+][+][+][+]
[+][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][+][ ][ ][+]
[+][+][ ][ ][ ][+][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][+][+][ ][ ]
[+][ ][ ][ ][ ][+][+][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][+][ ][+][ ][ ][ ][ ][ ][ ][+][ ]
[ ][ ][ ][ ][ ][+][+][ ][+][+][+][ ][ ][ ][ ][ ][+][+][ ][ ][ ][+][ ][ ][ ][ ][ ][ ][ ][ ]
[ ][ ][ ][ ][ ][ ][ ][ ][+][+][ ][ ][ ][ ][ ][+][ ][ ][+][+][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ]
[ ][ ][ ][ ][ ][+][ ][ ][ ][ ][ ][ ][ ][ ][ ][+][+][+][+][+][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ]
[ ][ ][ ][ ][ ][+][ ][+][+][ ][ ][ ][ ][ ][ ][ ][+][+][ ][ ][ ][ ][ ][+][ ][ ][ ][ ][ ][ ]
[ ][ ][ ][ ][ ][ ][ ][+][+][ ][+][+][+][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][+][ ][ ][ ][ ][ ][ ]
[ ][ ][ ][ ][ ][ ][ ][ ][+][ ][ ][+][+][+][ ][ ][+][ ][+][ ][ ][ ][+][ ][ ][ ][ ][ ][ ][ ]
[ ][ ][ ][ ][ ][ ][ ][ ][+][+][+][ ][ ][+][+][ ][+][ ][+][+][ ][ ][+][ ][ ][ ][ ][ ][ ][ ]
[ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][+][+][ ][ ][ ][ ][ ][ ][+][ ][ ][+][ ][ ][ ][ ][ ][ ]
[ ][ ][ ][ ][ ][ ][ ][ ][ ][+][ ][ ][+][+][ ][ ][+][ ][ ][ ][ ][ ][+][ ][ ][ ][ ][ ][ ][ ]
[ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][+][+][+][ ][ ][ ][ ][+][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ]
[ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][+][+][+][ ][ ][ ][ ][+][+][+][ ][ ][ ][ ][ ][ ][ ][ ][ ]
[ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][+][+][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ]
[ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][+][+][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ]
[ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][+][+][ ]
[ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][ ][+][ ][+][ ]
Step:  9, Live Cells:  94.
```