#include <iostream>

using namespace std;

void registrarEquipos(string nombres[], int cant);
void jugarTorneo(string nombres[], int puntos[], int golesFavor[], int golesContra[], int cant);
void ordenarTabla(string nombres[], int puntos[], int golesFavor[], int golesContra[], int cant);
void mostrarTabla(string nombres[], int puntos[], int golesFavor[], int golesContra[], int cant);
void partidoDesempate(string nombres[], int puntos[], int golesFavor[], int golesContra[]);

int main() {

    int cant;

    cout << endl;
    cout << "   SISTEMA DE GESTION DE TORNEOS UMES" << endl;
    cout << endl;

    do {
        cout << "Ingrese cantidad de equipos (4, 8 o 16): ";
        cin >> cant;
    } while (cant != 4 && cant != 8 && cant != 16);

    string nombres[16];
    int puntos[16] = {0};
    int golesFavor[16] = {0};
    int golesContra[16] = {0};

    registrarEquipos(nombres, cant);

    jugarTorneo(nombres, puntos, golesFavor, golesContra, cant);

    ordenarTabla(nombres, puntos, golesFavor, golesContra, cant);

    mostrarTabla(nombres, puntos, golesFavor, golesContra, cant);

    if (puntos[0] == puntos[1] &&
        golesFavor[0] == golesFavor[1] &&
        golesContra[0] == golesContra[1]) {

        cout << endl << "EMPATE ABSOLUTO DETECTADO" << endl;

        partidoDesempate(nombres, puntos, golesFavor, golesContra);

        ordenarTabla(nombres, puntos, golesFavor, golesContra, cant);

        cout << endl << "TABLA ACTUALIZADA" << endl;

        mostrarTabla(nombres, puntos, golesFavor, golesContra, cant);

        cout << endl << "GRACIAS POR USAR GESTION DE TORNEOS UMES Y FELIZ FIN DE SEMESTRE" << endl;
    }

}

void registrarEquipos(string nombres[], int cant) {

    for (int i = 0; i < cant; i++) {

        bool repetido;

        do {

            repetido = false;

            cout << "Ingrese nombre del equipo " << i + 1 << ": ";
            cin >> nombres[i];

            for (int j = 0; j < i; j++) {

                if (nombres[i] == nombres[j]) {
                    cout << "nombre repetido" << endl;
                    repetido = true;
                }
            }

        } while (repetido);
    }
}

void jugarTorneo(string nombres[], int puntos[], int golesFavor[], int golesContra[], int cant) {

    int g1, g2;

    cout << endl << "   INICIO DEL TORNEO" << endl;

    for (int i = 0; i < cant; i++) {

        for (int j = i + 1; j < cant; j++) {

            cout << endl << nombres[i]  << " VS "  << nombres[j] << endl;

            cout << "Goles de " << nombres[i] << ": ";
            cin >> g1;

            cout << "Goles de " << nombres[j] << ": ";
            cin >> g2;

            golesFavor[i] += g1;
            golesContra[i] += g2;

            golesFavor[j] += g2;
            golesContra[j] += g1;

            if (g1 > g2) {

                puntos[i] += 3;

            } else if (g2 > g1) {

                puntos[j] += 3;

            } else {

                puntos[i] += 1;
                puntos[j] += 1;
            }
        }
    }
}

void ordenarTabla(string nombres[], int puntos[], int golesFavor[], int golesContra[], int cant) {

    for (int i = 0; i < cant - 1; i++) {

        int mejor = i;

        for (int j = i + 1; j < cant; j++) {

            bool cambiar = false;

            if (puntos[j] > puntos[mejor]) {

                cambiar = true;

            } else if (puntos[j] == puntos[mejor]) {

                if (golesFavor[j] > golesFavor[mejor]) {

                    cambiar = true;

                } else if (golesFavor[j] == golesFavor[mejor]) {

                    if (golesContra[j] < golesContra[mejor]) {

                        cambiar = true;
                    }
                }
            }

            if (cambiar) {
                mejor = j;
            }
        }

        if (mejor != i) {

            string auxNombre;
            int aux;

            auxNombre = nombres[i];
            nombres[i] = nombres[mejor];
            nombres[mejor] = auxNombre;

            aux = puntos[i];
            puntos[i] = puntos[mejor];
            puntos[mejor] = aux;

            aux = golesFavor[i];
            golesFavor[i] = golesFavor[mejor];
            golesFavor[mejor] = aux;

            aux = golesContra[i];
            golesContra[i] = golesContra[mejor];
            golesContra[mejor] = aux;
        }
    }
}

void mostrarTabla(string nombres[], int puntos[], int golesFavor[], int golesContra[], int cant) {

    cout << endl << "          TABLA DE POSICIONES" << endl;
    cout << endl;

    cout << "POS\tEQUIPO\tPTS\tGF\tGC\n";

    for (int i = 0; i < cant; i++) {

        cout << i + 1 << "\t"  << nombres[i] << "\t"  << puntos[i] << "\t" << golesFavor[i] << "\t" << golesContra[i] << endl;
    }
}

void partidoDesempate(string nombres[], int puntos[], int golesFavor[], int golesContra[]) {

    int g1, g2;

    do {

        cout << endl << "Partido de desempate" << endl;

        cout << nombres[0] << ": ";
        cin >> g1;

        cout << nombres[1] << ": ";
        cin >> g2;

        if (g1 == g2) {
            cout << "No puede haber empate" << endl;
        }

    } while (g1 == g2);

    golesFavor[0] += g1;
    golesContra[0] += g2;

    golesFavor[1] += g2;
    golesContra[1] += g1;

    if (g1 > g2) {
        puntos[0] += 3;
    } else {
        puntos[1] += 3;
    }
}