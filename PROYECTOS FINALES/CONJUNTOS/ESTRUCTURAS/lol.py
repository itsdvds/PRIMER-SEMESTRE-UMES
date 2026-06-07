import customtkinter as ctk
from tkinter import messagebox

# Configuración visual
ctk.set_appearance_mode("dark")
ctk.set_default_color_theme("blue")


class AppConjuntos:

    def __init__(self):

        # Crear ventana principal
        self.ventana = ctk.CTk()
        self.ventana.geometry("700x600")
        self.ventana.title("VISUAL BETA - Versión Estudio")

        # Diccionario donde se guardarán los conjuntos
        self.conjuntos = {}

        # Aquí se guardan las cajas de texto
        self.entries = {}

        # Título
        titulo = ctk.CTkLabel(
            self.ventana,
            text="VISUAL BETA V2",
            font=("Arial", 30, "bold")
        )
        titulo.pack(pady=20)

        # Selector de cantidad de conjuntos
        self.combo = ctk.CTkOptionMenu(
            self.ventana,
            values=["1", "2", "3", "4", "5"]
        )
        self.combo.pack(pady=10)

        # Botón para crear inputs
        boton_crear = ctk.CTkButton(
            self.ventana,
            text="Crear Conjuntos",
            command=self.crear_inputs
        )
        boton_crear.pack(pady=10)

        # Frame donde aparecerán los inputs
        self.frame_inputs = ctk.CTkFrame(self.ventana)
        self.frame_inputs.pack(pady=20, fill="x", padx=20)

        # Botones de operaciones
        self.boton_guardar = ctk.CTkButton(
            self.ventana,
            text="Guardar Conjuntos",
            command=self.guardar_conjuntos
        )
        self.boton_guardar.pack(pady=5)

        self.boton_union = ctk.CTkButton(
            self.ventana,
            text="Unión",
            command=self.union
        )
        self.boton_union.pack(pady=5)

        self.boton_inter = ctk.CTkButton(
            self.ventana,
            text="Intersección",
            command=self.interseccion
        )
        self.boton_inter.pack(pady=5)

        # Caja donde se muestran resultados
        self.resultado = ctk.CTkTextbox(
            self.ventana,
            height=150
        )
        self.resultado.pack(fill="both", expand=True, padx=20, pady=20)

    # ----------------------------------------------------
    # CREAR INPUTS
    # ----------------------------------------------------
    def crear_inputs(self):

        # Limpiar widgets anteriores
        for widget in self.frame_inputs.winfo_children():
            widget.destroy()

        self.entries.clear()

        cantidad = int(self.combo.get())

        # Crear un input por cada conjunto
        for i in range(cantidad):

            letra = chr(65 + i)  # A, B, C...

            label = ctk.CTkLabel(
                self.frame_inputs,
                text=f"Conjunto {letra}"
            )
            label.pack()

            entry = ctk.CTkEntry(
                self.frame_inputs,
                placeholder_text="Ejemplo: 1,2,3"
            )
            entry.pack(pady=5)

            # Guardar el input en el diccionario
            self.entries[letra] = entry

    # ----------------------------------------------------
    # GUARDAR CONJUNTOS
    # ----------------------------------------------------
    def guardar_conjuntos(self):

        self.conjuntos.clear()

        # Recorrer cada input
        for letra, entry in self.entries.items():

            texto = entry.get()

            # Separar elementos por coma
            elementos = texto.split(",")

            # Eliminar espacios
            conjunto = {x.strip() for x in elementos if x.strip()}

            # Guardar conjunto
            self.conjuntos[letra] = conjunto

        messagebox.showinfo(
            "Éxito",
            "Conjuntos guardados"
        )

    # ----------------------------------------------------
    # UNIÓN
    # ----------------------------------------------------
    def union(self):

        if not self.conjuntos:
            return

        # Obtener todos los conjuntos
        lista = list(self.conjuntos.values())

        # Hacer unión
        resultado = set.union(*lista)

        self.mostrar_resultado("UNIÓN", resultado)

    # ----------------------------------------------------
    # INTERSECCIÓN
    # ----------------------------------------------------
    def interseccion(self):

        if not self.conjuntos:
            return

        lista = list(self.conjuntos.values())

        resultado = set.intersection(*lista)

        self.mostrar_resultado(
            "INTERSECCIÓN",
            resultado
        )

    # ----------------------------------------------------
    # MOSTRAR RESULTADOS
    # ----------------------------------------------------
    def mostrar_resultado(self, titulo, resultado):

        self.resultado.delete("0.0", "end")

        texto = f"{titulo}\n\n"

        texto += "{ " + ", ".join(resultado) + " }"

        self.resultado.insert("0.0", texto)

    # ----------------------------------------------------
    # EJECUTAR APP
    # ----------------------------------------------------
    def ejecutar(self):
        self.ventana.mainloop()


# Iniciar programa
if __name__ == "__main__":
    app = AppConjuntos()
    app.ejecutar()