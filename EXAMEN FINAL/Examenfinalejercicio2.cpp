#include <iostream>

using namespace std;

int main (){

    // meter los datos de las encuestas de 10 personas

    string nombre[10];
    string direccion[10];
    string telefono[10];
    int edad[10];

    cout << "Ingrese los datos de los encuestados" << endl;

    for (int i = 0; i < 10; i++) {
        cout << "Encuestado " << (i + 1) << endl;

        cout << "Nombre: ";
        getline(cin >> ws, nombre[i]);

        cout << "Edad: ";
        cin >> edad[i];

        cout << "Direccion: ";
        getline(cin >> ws, direccion[i]);

        cout << "Telefono: ";
        getline(cin >> ws, telefono[i]);
        
    }

    cout << "LISTA DE ENCUESTADOS" << endl;

    for (int i = 0; i < 10; i++) {
        cout << "Encuestado #" << (i + 1) << endl;
        cout << "Nombre    : " << nombre[i] << endl;
        cout << "Edad      : " << edad[i] << endl;
        cout << "Direccion : " << direccion[i] << endl;
        cout << "Telefono  : " << telefono[i] << endl;
    }

}
