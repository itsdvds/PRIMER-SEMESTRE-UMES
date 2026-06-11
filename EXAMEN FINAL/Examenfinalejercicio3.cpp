#include <iostream>

using namespace std;

int main (){

    // Amperaje voltaje y resistenica

    char opcion;

    cout << "Calcular resistencia, amperaje o voltaje" << endl;
    cout << "Ingrese I para calcular amperaje ";
    cout << "Ingrese V para calcular voltaje ";
    cout << "Ingrese R para calcular resistencia ";
    cout << "Ingrese su opcion: ";
    cin >> opcion;

    switch (opcion)
    {
    case 'V':
    case 'v': {
        double amperaje, voltaje, resistencia;

            cout << "Encontrar voltaje" << endl;
            cout << "Ingrese amperaje: ";
            cin >> amperaje;
            cout << "Ingrese resistencia: ";
            cin >> resistencia;

            voltaje = amperaje * resistencia;

            cout << "El voltaje es de " << voltaje << " Voltios" << endl;
            break;
    }

    case 'I':
    case 'i': {
        double amperaje, voltaje, resistencia;

            cout << "Encontrar amperaje" << endl;
            cout << "Ingrese voltaje: ";
            cin >> voltaje;
            cout << "Ingrese resistencia: ";
            cin >> resistencia;

            amperaje = voltaje / resistencia;

            cout << "El amperaje es de " << amperaje << " Amperios" << endl;
            break;
    }
    case 'R':
    case 'r': {
        double amperaje, voltaje, resistencia;

            cout << "Encontrar resistencia" << endl;
            cout << "Ingrese voltaje: ";
            cin >> voltaje;
            cout << "Ingrese amperaje: ";
            cin >> amperaje;

            resistencia = voltaje / amperaje;

            cout << "La resistencia es de " << resistencia << " Omnios" << endl;
            break;
    }
    
    default: {
        cout << "Opcion invalida" << endl;
    }
    }
}