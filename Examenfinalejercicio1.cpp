#include <iostream>

using namespace std;

int main (){

    // Grados conversiones

    char opcion;

    cout << "Conversion de grados C a F o K" << endl;
    cout << "Ingrese F para convetir de C a F o ingrese K para convertir de C a K: ";
    cin >> opcion;

    switch (opcion)
    {
    case 'F':
    case 'f': {
        double grados, resultadogrados;

            cout << "Convertir grados Celsius a Farenheit" << endl;
            cout << "Ingrese sus grados Celsius: ";
            cin >> grados;

            resultadogrados = ((grados * 9/5) + 32);

            cout << "El resultado de la conversion es " << resultadogrados << " grados Farenheit" << endl;
            break;
    }

    case 'K':
    case 'k': {
        double grados, resultadogrados;

            cout << "Convertir grados Celsius a Kelvin" << endl;
            cout << "Ingrese sus grados Celsius: ";
            cin >> grados;

            resultadogrados = grados  + 273.5;

            cout << "El resultado de la conversion es " << resultadogrados << " grados Kelvin" << endl;
            
        break;
    }
    
    default: {
        cout << "Opcion invalida" << endl;
    }
    }
}