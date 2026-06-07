import tkinter as tk
from tkinter import ttk, messagebox
import numpy as np

from matplotlib.backends.backend_tkagg import FigureCanvasTkAgg
import matplotlib
matplotlib.use("TkAgg")

import matplotlib.pyplot as plt
import matplotlib.patches as patches


class WorkspaceAnalisisProyecto:
    def __init__(self, root):
        self.root = root
        self.root.title("DataCore Workstation v5.6 — Control de Proyecto")
        self.root.geometry("1100x750")

        self.c_fondo = "#0F172A"             
        self.c_tarjeta = "#1E293B"          
        self.c_texto = "#F8FAFC"             
        self.c_input_bg = "#334155"          
        
        
        self.c_lima_brillante = "#A3E635"    
        self.c_negro_puro = "#000000"       
        self.c_btn_operacion = "#E2E8F0"     
        self.c_bg_selectores = "#1E293B"     
        self.colores_conjuntos = [
            "#0284C7", "#B45309", "#4D7C0F", "#6D28D9", "#BE123C",
            "#0369A1", "#A16207", "#15803D", "#7C3AED", "#B91C1C"
        ]

        self.root.configure(bg=self.c_fondo)

        self.conjuntos = {}
        self.universo = set()
        self.entries = {}
        self.checks_conjuntos = {}

        self.inicializar_interfaz_principal()

    def inicializar_interfaz_principal(self):
        self.frame_izquierdo = tk.Frame(self.root, bg=self.c_tarjeta, width=420)
        self.frame_izquierdo.pack(side="left", fill="both", padx=20, pady=20)
        self.frame_izquierdo.pack_propagate(False)

        self.frame_derecho = tk.Frame(self.root, bg=self.c_fondo)
        self.frame_derecho.pack(side="right", fill="both", expand=True, padx=20, pady=20)

        titulo_consola = tk.Label(
            self.frame_izquierdo,
            text="Estructura del Proyecto",
            font=("Segoe UI", 16, "bold"),
            fg=self.c_texto,
            bg=self.c_tarjeta
        )
        titulo_consola.pack(anchor="w", padx=20, pady=20)

        self.btn_crear_modulos = tk.Button(
            self.frame_izquierdo,
            text="＋ Crear Módulos de Datos",
            font=("Segoe UI", 11, "bold"),
            fg=self.c_negro_puro,
            bg=self.c_lima_brillante,
            relief="flat",
            padx=15,
            pady=8,
            command=self.solicitar_cantidad_modulos
        )
        self.btn_crear_modulos.pack(fill="x", padx=20, pady=10)

        self.container_dinamico = tk.Canvas(self.frame_izquierdo, bg=self.c_tarjeta, highlightthickness=0)
        self.scrollbar_dinamica = ttk.Scrollbar(self.frame_izquierdo, orient="vertical", command=self.container_dinamico.yview)
        self.scroll_frame = tk.Frame(self.container_dinamico, bg=self.c_tarjeta)

        self.scroll_frame.bind(
            "<Configure>",
            lambda e: self.container_dinamico.configure(scrollregion=self.container_dinamico.bbox("all"))
        )
        self.container_dinamico.create_window((0, 0), window=self.scroll_frame, anchor="nw")
        self.container_dinamico.configure(yscrollcommand=self.scrollbar_dinamica.set)

        self.configurar_panel_operaciones()

    def solicitar_cantidad_modulos(self):
        ventana_cantidad = tk.Toplevel(self.root)
        ventana_cantidad.title("Configuración Inicial")
        ventana_cantidad.geometry("380x200")
        ventana_cantidad.configure(bg=self.c_tarjeta)
        ventana_cantidad.resizable(False, False)
        ventana_cantidad.transient(self.root)
        ventana_cantidad.grab_set()

        lbl = tk.Label(
            ventana_cantidad,
            text="¿Cuántos módulos desea estructurar?\n(Rango permitido: 2 a 10)",
            font=("Segoe UI", 11),
            fg=self.c_texto,
            bg=self.c_tarjeta
        )
        lbl.pack(pady=20)

        combo = ttk.Combobox(
            ventana_cantidad,
            values=[str(i) for i in range(2, 11)],
            state="readonly",
            font=("Segoe UI", 11),
            width=10
        )
        combo.set("2")
        combo.pack(pady=5)

        def confirmar_seleccion():
            cantidad = int(combo.get())
            ventana_cantidad.destroy()
            self.generar_campos_modulos_input(cantidad)

        btn_confirmar = tk.Button(
            ventana_cantidad,
            text="Establecer",
            font=("Segoe UI", 10, "bold"),
            fg=self.c_negro_puro,
            bg=self.c_lima_brillante,
            relief="flat",
            padx=20,
            pady=6,
            command=confirmar_seleccion
        )
        btn_confirmar.pack(pady=20)

    def generar_campos_modulos_input(self, cantidad):
        for widget in self.scroll_frame.winfo_children():
            widget.destroy()
        self.entries.clear()

        self.container_dinamico.pack(side="left", fill="both", expand=True, padx=20, pady=10)
        self.scrollbar_dinamica.pack(side="right", fill="y", pady=10)

        lbl_ayuda = tk.Label(
            self.scroll_frame,
            text="Ingrese elementos separados por comas (Máx. 15):",
            font=("Segoe UI", 9, "italic"),
            fg=self.c_texto,
            bg=self.c_tarjeta
        )
        lbl_ayuda.pack(anchor="w", pady=5)

        for i in range(cantidad):
            letra = chr(65 + i)

            frame_linea = tk.Frame(self.scroll_frame, bg=self.c_tarjeta, pady=4)
            frame_linea.pack(fill="x", expand=True)

            lbl_modulo = tk.Label(
                frame_linea,
                text=f"Módulo {letra}:",
                font=("Segoe UI", 10, "bold"),
                fg=self.c_texto,
                bg=self.c_tarjeta
            )
            lbl_modulo.pack(side="left", padx=5)

            entry_modulo = tk.Entry(
                frame_linea,
                font=("Segoe UI", 10),
                fg="white",
                bg=self.c_input_bg,
                insertbackground="white",
                relief="flat",
                width=28
            )
            entry_modulo.pack(side="right", fill="x", expand=True, padx=5)

            self.entries[letra] = entry_modulo

        self.btn_crear_modulos.configure(text="⚙ Reconfigurar Módulos", bg=self.c_btn_operacion, fg=self.c_negro_puro)
        self.actualizar_seccion_selectores()

    def actualizar_seccion_selectores(self):
        for widget in self.scroll_frame_selectores.winfo_children():
            widget.destroy()
        self.checks_conjuntos.clear()

        for i, letra in enumerate(self.entries.keys()):
            var = tk.BooleanVar()
            
            chk = tk.Checkbutton(
                self.scroll_frame_selectores,
                text=f" Módulo {letra} ",
                variable=var,
                font=("Segoe UI", 12, "bold"),
                fg=self.c_lima_brillante,
                bg=self.c_bg_selectores,
                selectcolor=self.c_fondo,      
                activebackground=self.c_bg_selectores,
                activeforeground=self.c_lima_brillante
            )
            chk.grid(row=i // 2, column=i % 2, padx=15, pady=8, sticky="w")
            self.checks_conjuntos[letra] = var

    def configurar_panel_operaciones(self):
        titulo_analisis = tk.Label(
            self.frame_derecho,
            text="Matriz de Procesamiento General",
            font=("Segoe UI", 16, "bold"),
            fg=self.c_texto,
            bg=self.c_fondo
        )
        titulo_analisis.pack(anchor="w", pady=10)

        frame_seleccion_analisis = tk.LabelFrame(
            self.frame_derecho,
            text=" Selección de Módulos Activos (Marque para operar) ",
            font=("Segoe UI", 11, "bold"),
            fg=self.c_texto,
            bg=self.c_tarjeta,
            relief="flat",
            padx=15,
            pady=15
        )
        frame_seleccion_analisis.pack(fill="x", pady=10)

        canvas_selectores = tk.Canvas(frame_seleccion_analisis, bg=self.c_bg_selectores, highlightthickness=1, highlightbackground="#475569", height=90)
        scroll_sel = ttk.Scrollbar(frame_seleccion_analisis, orient="vertical", command=canvas_selectores.yview)
        self.scroll_frame_selectores = tk.Frame(canvas_selectores, bg=self.c_bg_selectores)

        self.scroll_frame_selectores.bind(
            "<Configure>",
            lambda e: canvas_selectores.configure(scrollregion=canvas_selectores.bbox("all"))
        )
        canvas_selectores.create_window((0, 0), window=self.scroll_frame_selectores, anchor="nw")
        canvas_selectores.configure(yscrollcommand=scroll_sel.set)

        canvas_selectores.pack(side="left", fill="both", expand=True)
        scroll_sel.pack(side="right", fill="y")

        lbl_consola_salida = tk.Label(
            self.frame_derecho,
            text="Terminal de Resultados Matemáticos:",
            font=("Segoe UI", 11, "bold"),
            fg=self.c_texto,
            bg=self.c_fondo
        )
        lbl_consola_salida.pack(anchor="w", pady=5)

        self.txt_resultado = tk.Text(
            self.frame_derecho,
            height=5,
            font=("Consolas", 12, "bold"),
            bg=self.c_tarjeta,
            fg=self.c_lima_brillante,
            relief="flat",
            padx=15,
            pady=15
        )
        self.txt_resultado.pack(fill="x", pady=10)

        frame_bloque_operaciones = tk.LabelFrame(
            self.frame_derecho,
            text=" Acciones de Segmentación Disponibles ",
            font=("Segoe UI", 11, "bold"),
            fg=self.c_texto,
            bg=self.c_tarjeta,
            relief="flat",
            padx=15,
            pady=15
        )
        frame_bloque_operaciones.pack(fill="both", expand=True, pady=10)

        operaciones = [
            ("Unión", self.operacion_union),
            ("Intersección", self.operacion_interseccion),
            ("Diferencia", self.operacion_diferencia),
            ("Dif. Inversa", self.operacion_diferencia_inversa),
            ("Dif. Simétrica", self.operacion_simetrica),
            ("Complemento", self.operacion_complemento),
        ]

        for i, (texto, comando) in enumerate(operaciones):
            
            btn = tk.Button(
                frame_bloque_operaciones,
                text=texto,
                font=("Segoe UI", 11, "bold"),
                fg=self.c_negro_puro,
                bg=self.c_btn_operacion,
                relief="raised",
                bd=2,
                pady=10,
                activebackground="#CBD5E1",
                activeforeground=self.c_negro_puro,
                command=comando
            )
            btn.grid(row=i // 2, column=i % 2, padx=8, pady=8, sticky="ew")
            frame_bloque_operaciones.grid_columnconfigure(i % 2, weight=1)

        btn_global = tk.Button(
            frame_bloque_operaciones,
            text="Ejecutar Análisis General",
            font=("Segoe UI", 12, "bold"),
            fg=self.c_negro_puro,
            bg=self.c_lima_brillante,
            relief="raised",
            bd=2,
            pady=12,
            activebackground="#84CC16",
            activeforeground=self.c_negro_puro,
            command=self.mostrar_grafica_general
        )
        btn_global.grid(row=3, column=0, columnspan=2, padx=8, pady=12, sticky="ew")

    def sincronizar_y_validar_datos(self):
        if not self.entries:
            messagebox.showwarning("Consola Vacía", "Primero debe inicializar y rellenar los módulos de datos.")
            return False

        self.conjuntos.clear()
        self.universo.clear()

        for letra, entry in self.entries.items():
            contenido = entry.get().strip()
            elementos = [e.strip() for e in contenido.split(",") if e.strip() != ""]

            if len(elementos) > 15:
                messagebox.showerror(
                    "Error de Capacidad",
                    f"El Módulo {letra} contiene {len(elementos)} variables. El límite absoluto es 15."
                )
                return False

            self.conjuntos[letra] = set(elementos)
            self.universo.update(elementos)
        return True

    def obtener_modulos_activos(self):
        activos = [letra for letra, var in self.checks_conjuntos.items() if var.get()]
        if not activos:
            messagebox.showwarning("Atención", "Seleccione al menos un módulo activo en las casillas.")
        return activos

    def imprimir_consola_texto(self, titulo, resultado):
        self.txt_resultado.delete("1.0", tk.END)
        ordenado = sorted(list(resultado))
        texto = f">> {titulo.upper()}\n\n" + ("{ " + ", ".join(ordenado) + " }" if ordenado else "[Conjunto Vacío / VOID]")
        self.txt_resultado.insert(tk.END, texto)

    def desplegar_ventana_grafico_flotante(self, seleccionados, tipo_operacion, resultado_matematico=None):
        ventana_render = tk.Toplevel(self.root)
        ventana_render.title(f"Visualizador Estructural — Modo: {tipo_operacion.upper()}")
        ventana_render.geometry("950x850")
        ventana_render.configure(bg=self.c_fondo)

        cant = len(seleccionados)

        fig, ax = plt.subplots(figsize=(9, 8))
        fig.patch.set_facecolor(self.c_fondo)
        ax.set_facecolor(self.c_fondo)

        ax.set_xlim(0.0, 1.0)
        ax.set_ylim(0.0, 1.0)
        ax.axis("off")

        centro_x, centro_y = 0.5, 0.5
        sets_actuales = [self.conjuntos[l] for l in seleccionados]
        elementos_compartidos = set.intersection(*sets_actuales) if len(sets_actuales) > 1 else set()
        total_compartidos = len(elementos_compartidos)

        if cant == 2:
            overlap = 0.06 if total_compartidos >= 5 else (0.09 if total_compartidos > 0 else 0.14)
            coords_base = [(0.5 - overlap, 0.5), (0.5 + overlap, 0.5)]
        else:
            radio_distribucion = 0.08 if total_compartidos >= 5 else (0.11 if total_compartidos > 0 else 0.15)
            coords_base = []
            for i in range(cant):
                ang = (2 * np.pi * i) / cant
                coords_base.append((centro_x + radio_distribucion * np.cos(ang), centro_y + radio_distribucion * np.sin(ang)))

        ancho, alto = 0.36, 0.28
        posiciones = {}

        for i, letra in enumerate(seleccionados):
            x, y = coords_base[i]
            posiciones[letra] = (x, y, ancho, alto)

            color = self.colores_conjuntos[(ord(letra) - 65) % len(self.colores_conjuntos)]
            alpha = 0.18

            if resultado_matematico is not None:
                if (tipo_operacion == "union" and len(self.conjuntos[letra] & resultado_matematico) > 0) or (tipo_operacion == "interseccion"):
                    color = self.c_lima_brillante
                    alpha = 0.45

            ovalo = patches.Ellipse((x, y), ancho, alto, angle=0, facecolor=color, edgecolor="#64748B", linewidth=2, alpha=alpha)
            ax.add_patch(ovalo)

            ax.text(x, y + (alto / 2) + 0.03, f"Mod {letra}", fontsize=13, color="#94A3B8", weight="bold", ha="center", va="center")

        regiones = {}
        for elemento in self.universo:
            pertenece = tuple(sorted([l for l in seleccionados if elemento in self.conjuntos[l]]))
            if pertenece:
                if pertenece not in regiones:
                    regiones[pertenece] = []
                regiones[pertenece].append(elemento)

        textos_dibujados = []
        np.random.seed(99)

        for region, elementos in regiones.items():
            px = sum(posiciones[l][0] for l in region) / len(region) if len(region) != cant else 0.5
            py = sum(posiciones[l][1] for l in region) / len(region) if len(region) != cant else 0.5

            for idx, el in enumerate(elementos):
                colocado = False
                for intento in range(600):
                    r_factor = 0.012 + (idx * 0.009) + (intento * 0.001)
                    angulo_p = (idx * 1.4) + (intento * 0.15)
                    item_x = px + r_factor * np.cos(angulo_p)
                    item_y = py + r_factor * np.sin(angulo_p)

                    toca_linea = False
                    for letra_c in seleccionados:
                        cx, cy, we, he = posiciones[letra_c]
                        rx, ry = we / 2, he / 2
                        valor_elipse = ((item_x - cx) ** 2) / (rx ** 2) + ((item_y - cy) ** 2) / (ry ** 2)
                        
                        if 0.84 <= valor_elipse <= 1.16:
                            toca_linea = True
                            break
                        if (letra_c in region) != (valor_elipse < 1.0):
                            toca_linea = True
                            break

                    if toca_linea:
                        continue

                    colision_texto = False
                    for tx, ty in textos_dibujados:
                        if abs(item_x - tx) < 0.048 and abs(item_y - ty) < 0.026:
                            colision_texto = True
                            break

                    if not colision_texto:
                        textos_dibujados.append((item_x, item_y))
                        colocado = True
                        color_letra = self.c_lima_brillante if (resultado_matematico is not None and el in resultado_matematico) else "#E2E8F0"
                        ax.text(item_x, item_y, el, fontsize=11, color=color_letra, weight="bold", ha="center", va="center")
                        break

                if not colocado:
                    item_x = px + (np.random.rand() - 0.5) * 0.02
                    item_y = py + (np.random.rand() - 0.5) * 0.02
                    textos_dibujados.append((item_x, item_y))
                    color_letra = self.c_lima_brillante if (resultado_matematico is not None and el in resultado_matematico) else "#E2E8F0"
                    ax.text(item_x, item_y, el, fontsize=11, color=color_letra, weight="bold", ha="center", va="center")

        plt.title("Mapeo Vectorial de Variables Dinámicas", color=self.c_lima_brillante, fontsize=13, fontweight="bold", pad=15)
        plt.tight_layout()

        canvas_grafico = FigureCanvasTkAgg(fig, master=ventana_render)
        canvas_grafico.draw()
        canvas_grafico.get_tk_widget().pack(fill="both", expand=True, padx=15, pady=15)
        plt.close(fig)

    def mostrar_grafica_general(self):
        if not self.sincronizar_y_validar_datos():
            return
        sel = list(self.conjuntos.keys())
        if not sel:
            messagebox.showwarning("Vacío", "No hay datos cargados para generar un mapa global.")
            return
        self.imprimir_consola_texto("Universo Analítico Completo", self.universo)
        self.desplegar_ventana_grafico_flotante(sel, "general", self.universo)

    def operacion_union(self):
        if not self.sincronizar_y_validar_datos():
            return
        sel = self.obtener_modulos_activos()
        if not sel:
            return
        union_total = set.union(*(self.conjuntos[s] for s in sel))
        inter_total = set.intersection(*(self.conjuntos[s] for s in sel))
        resultado = union_total - inter_total
        self.imprimir_consola_texto(f"Unión Exclusiva ({', '.join(sel)})", resultado)
        self.desplegar_ventana_grafico_flotante(sel, "union", resultado)

    def operacion_interseccion(self):
        if not self.sincronizar_y_validar_datos():
            return
        sel = self.obtener_modulos_activos()
        if len(sel) < 2:
            messagebox.showwarning("Error", "Marque mínimo 2 módulos activos para intersecciones por pares.")
            return
        resultado = set()
        for i in range(len(sel)):
            for j in range(i + 1, len(sel)):
                resultado.update(self.conjuntos[sel[i]] & self.conjuntos[sel[j]])
        self.imprimir_consola_texto(f"Intersección Cruzada por Pares ({', '.join(sel)})", resultado)
        self.desplegar_ventana_grafico_flotante(sel, "interseccion", resultado)

    def operacion_diferencia(self):
        if not self.sincronizar_y_validar_datos():
            return
        sel = self.obtener_modulos_activos()
        if not sel:
            return
        resultado = self.conjuntos[sel[0]].copy()
        for s in sel[1:]:
            resultado -= self.conjuntos[s]
        self.imprimir_consola_texto("Diferencia Operacional", resultado)
        self.desplegar_ventana_grafico_flotante(sel, "diferencia", resultado)

    def operacion_diferencia_inversa(self):
        if not self.sincronizar_y_validar_datos():
            return
        sel = self.obtener_modulos_activos()
        if not sel:
            return
        resultado = self.conjuntos[sel[-1]].copy()
        for s in sel[:-1]:
            resultado -= self.conjuntos[s]
        self.imprimir_consola_texto("Diferencia Operacional Inversa", resultado)
        self.desplegar_ventana_grafico_flotante(sel, "diferencia_inversa", resultado)

    def operacion_simetrica(self):
        if not self.sincronizar_y_validar_datos():
            return
        sel = self.obtener_modulos_activos()
        if not sel:
            return
        resultado = self.conjuntos[sel[0]].copy()
        for s in sel[1:]:
            resultado = resultado.symmetric_difference(self.conjuntos[s])
        self.imprimir_consola_texto("Exclusión Simétrica", resultado)
        self.desplegar_ventana_grafico_flotante(sel, "simetrica", resultado)

    def operacion_complemento(self):
        if not self.sincronizar_y_validar_datos():
            return
        sel = self.obtener_modulos_activos()
        if not sel:
            return
        union = set.union(*(self.conjuntos[s] for s in sel))
        resultado = self.universo - union
        self.imprimir_consola_texto("Componentes de Complemento", resultado)
        self.desplegar_ventana_grafico_flotante(sel, "complemento", resultado)


if __name__ == "__main__":
    root = tk.Tk()
    app = WorkspaceAnalisisProyecto(root)
    root.mainloop()