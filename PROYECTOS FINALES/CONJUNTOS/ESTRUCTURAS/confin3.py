import tkinter as tk
from tkinter import ttk, messagebox
import numpy as np

from matplotlib.backends.backend_tkagg import FigureCanvasTkAgg
import matplotlib
matplotlib.use("TkAgg")

import matplotlib.pyplot as plt
import matplotlib.patches as patches


class AppConjuntos:
    def __init__(self, root):
        self.root = root
        self.root.title("Aplicación de Conjuntos — Visual Pro V4")

        # ========= COLORES =========
        self.c_fondo = "#12081F"
        self.c_tarjeta = "#1E1333"
        self.c_texto = "#F1E9FF"
        self.c_dorado = "#FF2E93"  # Color Cyberpunk Pink estético
        self.c_input_bg = "#2B1D47"
        self.c_btn = "#7C3AED"
        self.c_btn_texto = "#320142"

        self.colores_conjuntos = [
            "#4e7c5a", "#3b6e8c", "#8c583b", "#704e8c", "#8c3b53",
            "#3b8c80", "#8ca13b", "#638c3b", "#4a3b8c", "#8c703b"
        ]

        self.root.configure(bg=self.c_fondo)
        self.root.geometry("1450x900")

        self.conjuntos = {}
        self.universo = set()

        self.canvas_grafico = None
        self.lbl_placeholder = None

        self.crear_pantalla_inicio()

    # =========================================================
    # LIMPIAR
    # =========================================================
    def limpiar_pantalla(self):
        for widget in self.root.winfo_children():
            widget.destroy()

    # =========================================================
    # PANTALLA INICIO
    # =========================================================
    def crear_pantalla_inicio(self):
        self.limpiar_pantalla()

        titulo = tk.Label(
            self.root,
            text="VISUAL PRO V4",
            font=("Helvetica", 36, "bold"),
            fg=self.c_texto,
            bg=self.c_fondo
        )
        titulo.pack(pady=60)

        pregunta = tk.Label(
            self.root,
            text="¿Cuántos conjuntos deseas usar? (2 a 10)",
            font=("Helvetica", 14),
            fg=self.c_texto,
            bg=self.c_fondo
        )
        pregunta.pack(pady=10)

        estilo = ttk.Style()
        estilo.theme_use("default")

        estilo.configure(
            "TCombobox",
            fieldbackground=self.c_input_bg,
            background=self.c_tarjeta,
            foreground="white"
        )

        self.combo_cantidad = ttk.Combobox(
            self.root,
            values=[str(i) for i in range(2, 11)],
            state="readonly",
            font=("Helvetica", 12)
        )

        self.combo_cantidad.set("2")
        self.combo_cantidad.pack(pady=15)

        btn = tk.Button(
            self.root,
            text="Continuar",
            font=("Helvetica", 12, "bold"),
            fg=self.c_btn_texto,
            bg=self.c_btn,
            relief="flat",
            padx=30,
            pady=10,
            activebackground=self.c_dorado,
            command=self.configurar_elementos
        )

        btn.pack(pady=30)

    # =========================================================
    # PANTALLA INGRESO
    # =========================================================
    def configure_canvas_scroll(self, canvas):
        canvas.configure(scrollregion=canvas.bbox("all"))

    def configurar_elementos(self):
        self.num_conjuntos = int(self.combo_cantidad.get())

        self.limpiar_pantalla()

        canvas = tk.Canvas(
            self.root,
            bg=self.c_fondo,
            highlightthickness=0
        )

        scrollbar = ttk.Scrollbar(
            self.root,
            orient="vertical",
            command=canvas.yview
        )

        scrollable_frame = tk.Frame(canvas, bg=self.c_fondo)

        scrollable_frame.bind(
            "<Configure>",
            lambda e: self.configure_canvas_scroll(canvas)
        )

        canvas.create_window(
            (0, 0),
            window=scrollable_frame,
            anchor="nw"
        )

        canvas.configure(yscrollcommand=scrollbar.set)

        lbl = tk.Label(
            scrollable_frame,
            text="Ingresa elementos separados por comas que no se excedan de 15 elementos",
            font=("Helvetica", 14, "italic"),
            fg=self.c_texto,
            bg=self.c_fondo
        )

        lbl.pack(pady=20)

        self.entries = {}

        for i in range(self.num_conjuntos):
            letra = chr(65 + i)

            frame = tk.Frame(
                scrollable_frame,
                bg=self.c_tarjeta,
                padx=15,
                pady=10
            )

            frame.pack(fill="x", padx=40, pady=7)

            lbl_letra = tk.Label(
                frame,
                text=f"Conjunto {letra}:",
                font=("Helvetica", 12, "bold"),
                fg=self.c_texto,
                bg=self.c_tarjeta
            )

            lbl_letra.pack(side="left", padx=5)

            entry = tk.Entry(
                frame,
                font=("Helvetica", 12),
                fg="white",
                bg=self.c_input_bg,
                insertbackground="white",
                relief="flat"
            )

            entry.pack(side="right", fill="x", expand=True)

            self.entries[letra] = entry

        canvas.pack(side="left", fill="both", expand=True, padx=20, pady=10)
        scrollbar.pack(side="right", fill="y")

        btn = tk.Button(
            self.root,
            text="Calcular y Graficar",
            font=("Helvetica", 12, "bold"),
            fg=self.c_btn_texto,
            bg=self.c_btn,
            relief="flat",
            padx=30,
            pady=10,
            activebackground=self.c_dorado,
            command=self.validar_y_guardar
        )

        btn.pack(pady=20)

    # =========================================================
    # VALIDAR
    # =========================================================
    def validar_y_guardar(self):
        self.conjuntos.clear()
        self.universo.clear()

        for letra, entry in self.entries.items():
            contenido = entry.get().strip()
            elementos = [
                e.strip()
                for e in contenido.split(",")
                if e.strip() != ""
            ]

            if len(elementos) > 15:
                messagebox.showerror(
                    "Error",
                    f"El conjunto {letra} supera 15 elementos."
                )
                return

            self.conjuntos[letra] = set(elementos)
            self.universo.update(elementos)

        self.crear_pantalla_operaciones()

    # =========================================================
    # PANTALLA OPERACIONES
    # =========================================================
    def crear_pantalla_operaciones(self):
        self.limpiar_pantalla()

        frame_izq = tk.Frame(
            self.root,
            bg=self.c_fondo,
            width=430
        )
        frame_izq.pack(
            side="left",
            fill="both",
            padx=15,
            pady=15
        )
        frame_izq.pack_propagate(False)

        self.frame_derecha = tk.Frame(
            self.root,
            bg=self.c_tarjeta
        )
        self.frame_derecha.pack(
            side="right",
            fill="both",
            expand=True,
            padx=15,
            pady=15
        )

        titulo = tk.Label(
            frame_izq,
            text="Panel de Operaciones",
            font=("Helvetica", 18, "bold"),
            fg=self.c_texto,
            bg=self.c_fondo
        )
        titulo.pack(anchor="w", pady=5)

        frame_sel = tk.LabelFrame(
            frame_izq,
            text="Selecciona conjuntos",
            font=("Helvetica", 11, "bold"),
            fg=self.c_texto,
            bg=self.c_tarjeta,
            relief="flat",
            padx=10,
            pady=10
        )
        frame_sel.pack(fill="x", pady=8)

        self.checks_conjuntos = {}

        for i, letra in enumerate(self.conjuntos.keys()):
            var = tk.BooleanVar()
            chk = tk.Checkbutton(
                frame_sel,
                text=letra,
                variable=var,
                font=("Helvetica", 11, "bold"),
                fg=self.c_texto,
                bg=self.c_tarjeta,
                selectcolor=self.c_fondo
            )
            chk.grid(
                row=i // 5,
                column=i % 5,
                padx=8,
                pady=5,
                sticky="w"
            )
            self.checks_conjuntos[letra] = var

        lbl_res = tk.Label(
            frame_izq,
            text="Resultado:",
            font=("Helvetica", 12, "bold"),
            fg=self.c_texto,
            bg=self.c_fondo
        )
        lbl_res.pack(anchor="w", pady=5)

        self.txt_resultado = tk.Text(
            frame_izq,
            height=5,
            font=("Helvetica", 12),
            bg=self.c_input_bg,
            fg=self.c_dorado,
            relief="flat",
            padx=10,
            pady=10
        )
        self.txt_resultado.pack(fill="x", pady=5)

        frame_btns = tk.Frame(frame_izq, bg=self.c_fondo)
        frame_btns.pack(fill="x", pady=10)

        # Matriz simplificada de operaciones requerida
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
                frame_btns,
                text=texto,
                font=("Helvetica", 10, "bold"),
                fg=self.c_btn_texto,
                bg=self.c_btn,
                relief="flat",
                pady=8,
                activebackground=self.c_dorado,
                command=comando
            )
            btn.grid(
                row=i // 2,
                column=i % 2,
                padx=5,
                pady=5,
                sticky="ew"
            )
            frame_btns.grid_columnconfigure(i % 2, weight=1)

        btn_general = tk.Button(
            frame_btns,
            text="📊 Gráfica General",
            font=("Helvetica", 10, "bold"),
            fg=self.c_btn_texto,
            bg=self.c_btn,
            relief="flat",
            pady=8,
            activebackground=self.c_dorado,
            command=self.mostrar_grafica_general
        )
        btn_general.grid(
            row=3,
            column=0,
            padx=5,
            pady=5,
            sticky="ew"
        )

        btn_volver = tk.Button(
            frame_btns,
            text="↩ Volver",
            font=("Helvetica", 10, "bold"),
            fg=self.c_btn_texto,
            bg=self.c_btn,
            relief="flat",
            pady=8,
            activebackground=self.c_dorado,
            command=self.crear_pantalla_inicio
        )
        btn_volver.grid(
            row=3,
            column=1,
            padx=5,
            pady=5,
            sticky="ew"
        )

        self.lbl_placeholder = tk.Label(
            self.frame_derecha,
            text="Selecciona conjuntos y ejecuta operación",
            font=("Helvetica", 15, "italic"),
            fg=self.c_texto,
            bg=self.c_tarjeta
        )
        self.lbl_placeholder.pack(expand=True)

    # =========================================================
    # OBTENER SELECCIONADOS
    # =========================================================
    def obtener_seleccionados(self):
        seleccionados = [
            letra
            for letra, var in self.checks_conjuntos.items()
            if var.get()
        ]
        if not seleccionados:
            messagebox.showwarning(
                "Atención",
                "Selecciona al menos un conjunto."
            )
        return seleccionados

    # =========================================================
    # TEXTO RESULTADO
    # =========================================================
    def mostrar_resultado_texto(self, titulo, resultado):
        self.txt_resultado.delete("1.0", tk.END)
        ordenado = sorted(list(resultado))
        texto = (
            f"📌 {titulo}\n\n"
            + ("{ " + ", ".join(ordenado) + " }" if ordenado else "Ø")
        )
        self.txt_resultado.insert(tk.END, texto)

    # =========================================================
    # GRAFICADOR CON PROTECCIÓN PERIMETRAL Y TEXTO MINIMALISTA
    # =========================================================
    def actualizar_grafico_interfaz(
        self,
        seleccionados,
        tipo_operacion,
        resultado_matematico=None
    ):
        if self.lbl_placeholder:
            self.lbl_placeholder.destroy()
            self.lbl_placeholder = None

        if self.canvas_grafico:
            self.canvas_grafico.get_tk_widget().destroy()

        cant = len(seleccionados)

        fig, ax = plt.subplots(figsize=(10, 8.5))
        fig.patch.set_facecolor(self.c_fondo)
        ax.set_facecolor(self.c_fondo)

        ax.set_xlim(0.0, 1.0)
        ax.set_ylim(0.0, 1.0)
        ax.axis("off")

        centro_x = 0.5
        centro_y = 0.5

        # --- Intersección dinámica proporcional ---
        sets_actuales = [self.conjuntos[l] for l in seleccionados]
        elementos_compartidos = set.intersection(*sets_actuales) if len(sets_actuales) > 1 else set()
        total_compartidos = len(elementos_compartidos)

        if cant == 2:
            if total_compartidos >= 5:
                overlap = 0.06
            elif total_compartidos > 0:
                overlap = 0.09
            else:
                overlap = 0.14
            coords_base = [(0.5 - overlap, 0.5), (0.5 + overlap, 0.5)]
        else:
            if total_compartidos >= 5:
                radio_distribucion = 0.08
            elif total_compartidos > 0:
                radio_distribucion = 0.11
            else:
                radio_distribucion = 0.15
            
            coords_base = []
            for i in range(cant):
                ang = (2 * np.pi * i) / cant
                coords_base.append((
                    centro_x + radio_distribucion * np.cos(ang),
                    centro_y + radio_distribucion * np.sin(ang)
                ))

        ancho = 0.36
        alto = 0.28
        posiciones = {}

        # Dibujo de óvalos
        for i, letra in enumerate(seleccionados):
            x, y = coords_base[i]
            posiciones[letra] = (x, y, ancho, alto)

            color = self.colores_conjuntos[
                (ord(letra) - 65) % len(self.colores_conjuntos)
            ]
            alpha = 0.25

            if resultado_matematico is not None:
                if (tipo_operacion == "union" and len(self.conjuntos[letra] & resultado_matematico) > 0) or (tipo_operacion == "interseccion"):
                    color = self.c_dorado
                    alpha = 0.50

            ovalo = patches.Ellipse(
                (x, y),
                ancho,
                alto,
                angle=0,
                facecolor=color,
                edgecolor="white",
                linewidth=2.5,
                alpha=alpha
            )
            ax.add_patch(ovalo)

            ax.text(
                x,
                y + (alto / 2) + 0.03,
                letra,
                fontsize=18,
                color="white",
                weight="bold",
                ha="center",
                va="center"
            )

        # Clasificación de regiones matemáticas
        regiones = {}
        for elemento in self.universo:
            pertenece = tuple(sorted([l for l in seleccionados if elemento in self.conjuntos[l]]))
            if pertenece:
                if pertenece not in regiones:
                    regiones[pertenece] = []
                regiones[pertenece].append(elemento)

        # Motor de posicionamiento anti-colisión estricto sin recuadros (cajas)
        textos_dibujados = []
        np.random.seed(61)

        for region, elementos in regiones.items():
            if len(region) == cant:
                px, py = 0.5, 0.5
            else:
                px = sum(posiciones[l][0] for l in region) / len(region)
                py = sum(posiciones[l][1] for l in region) / len(region)

            for idx, el in enumerate(elementos):
                colocado = False
                
                for intento in range(600):
                    r_factor = 0.012 + (idx * 0.009) + (intento * 0.001)
                    angulo_p = (idx * 1.4) + (intento * 0.15)
                    
                    item_x = px + r_factor * np.cos(angulo_p)
                    item_y = py + r_factor * np.sin(angulo_p)

                    # BLINDAJE MATEMÁTICO: Evitar bordes a toda costa
                    toca_linea = False
                    for letra_c in seleccionados:
                        cx, cy, we, he = posiciones[letra_c]
                        rx, ry = we / 2, he / 2

                        valor_elipse = ((item_x - cx) ** 2) / (rx ** 2) + ((item_y - cy) ** 2) / (ry ** 2)
                        
                        # Margen de exclusión ampliado: prohibido acercarse al perímetro (línea blanca)
                        if 0.84 <= valor_elipse <= 1.16:
                            toca_linea = True
                            break
                        
                        # Consistencia de pertenencia lógica regional
                        debe_estar_dentro = letra_c in region
                        esta_dentro = valor_elipse < 1.0
                        if debe_estar_dentro != esta_dentro:
                            toca_linea = True
                            break

                    if toca_linea:
                        continue

                    # Control de superposición entre los propios caracteres
                    colision_texto = False
                    for tx, ty in textos_dibujados:
                        if abs(item_x - tx) < 0.048 and abs(item_y - ty) < 0.026:
                            colision_texto = True
                            break

                    if not colision_texto:
                        textos_dibujados.append((item_x, item_y))
                        colocado = True
                        
                        color_letra = self.c_dorado if (resultado_matematico is not None and el in resultado_matematico) else "white"

                        # Renderizado directo y minimalista (sin la propiedad bbox/cuadrado)
                        ax.text(
                            item_x, item_y,
                            el,
                            fontsize=11,
                            color=color_letra,
                            weight="bold",
                            ha="center",
                            va="center"
                        )
                        break

                # Fallback seguro en caso de sobrepoblación extrema
                if not colocado:
                    item_x = px + (np.random.rand() - 0.5) * 0.02
                    item_y = py + (np.random.rand() - 0.5) * 0.02
                    textos_dibujados.append((item_x, item_y))
                    
                    color_letra = self.c_dorado if (resultado_matematico is not None and el in resultado_matematico) else "white"
                    
                    ax.text(
                        item_x, item_y,
                        el,
                        fontsize=11,
                        color=color_letra,
                        weight="bold",
                        ha="center",
                        va="center"
                    )

        plt.title(
            "Resultado de Operación",
            color=self.c_dorado,
            fontsize=15,
            fontweight="bold"
        )

        plt.tight_layout()

        self.canvas_grafico = FigureCanvasTkAgg(fig, master=self.frame_derecha)
        self.canvas_grafico.draw()
        self.canvas_grafico.get_tk_widget().pack(fill="both", expand=True)
        plt.close(fig)

    # =========================================================
    # GRAFICA GENERAL
    # =========================================================
    def mostrar_grafica_general(self):
        sel = list(self.conjuntos.keys())
        self.mostrar_resultado_texto("Universo General", self.universo)
        self.actualizar_grafico_interfaz(sel, "general", self.universo)

    # =========================================================
    # OPERACIONES ACTUALIZADAS (UNIFICADAS)
    # =========================================================
    def operacion_union(self):
        """Hace la antigua función de Unión Exclusiva (Unión menos intersección total)"""
        sel = self.obtener_seleccionados()
        if not sel:
            return

        union_total = set.union(*(self.conjuntos[s] for s in sel))
        inter_total = set.intersection(*(self.conjuntos[s] for s in sel))
        resultado = union_total - inter_total

        self.mostrar_resultado_texto(f"Unión Exclusiva ({', '.join(sel)})", resultado)
        self.actualizar_grafico_interfaz(sel, "union", resultado)

    def operacion_interseccion(self):
        """Hace la antigua función de Intersección por Pares"""
        sel = self.obtener_seleccionados()
        if len(sel) < 2:
            messagebox.showwarning("Atención", "Selecciona mínimo 2 conjuntos para cruzar por pares.")
            return

        resultado = set()
        for i in range(len(sel)):
            for j in range(i + 1, len(sel)):
                resultado.update(self.conjuntos[sel[i]] & self.conjuntos[sel[j]])

        self.mostrar_resultado_texto(f"Intersección por Pares ({', '.join(sel)})", resultado)
        self.actualizar_grafico_interfaz(sel, "interseccion", resultado)

    def operacion_diferencia(self):
        sel = self.obtener_seleccionados()
        if not sel:
            return
        resultado = self.conjuntos[sel[0]].copy()
        for s in sel[1:]:
            resultado -= self.conjuntos[s]
        self.mostrar_resultado_texto("Diferencia", resultado)
        self.actualizar_grafico_interfaz(sel, "diferencia", resultado)

    def operacion_diferencia_inversa(self):
        sel = self.obtener_seleccionados()
        if not sel:
            return
        resultado = self.conjuntos[sel[-1]].copy()
        for s in sel[:-1]:
            resultado -= self.conjuntos[s]
        self.mostrar_resultado_texto("Diferencia Inversa", resultado)
        self.actualizar_grafico_interfaz(sel, "diferencia_inversa", resultado)

    def operacion_simetrica(self):
        sel = self.obtener_seleccionados()
        if not sel:
            return
        resultado = self.conjuntos[sel[0]].copy()
        for s in sel[1:]:
            resultado = resultado.symmetric_difference(self.conjuntos[s])
        self.mostrar_resultado_texto("Diferencia Simétrica", resultado)
        self.actualizar_grafico_interfaz(sel, "simetrica", resultado)

    def operacion_complemento(self):
        sel = self.obtener_seleccionados()
        if not sel:
            return
        union = set.union(*(self.conjuntos[s] for s in sel))
        resultado = self.universo - union
        self.mostrar_resultado_texto("Complemento", resultado)
        self.actualizar_grafico_interfaz(sel, "complemento", resultado)


# =========================================================
# MAIN
# =========================================================
if __name__ == "__main__":
    root = tk.Tk()
    app = AppConjuntos(root)
    root.mainloop()