document.addEventListener('DOMContentLoaded', () => {

    /*
    |--------------------------------------------------------------------------
    | CALCULAR EDAD
    |--------------------------------------------------------------------------
    */

    const fechaNacimiento = document.getElementById('fecha_nacimiento');
    const edad = document.getElementById('edad');

    function calcularEdad() {

        if (!fechaNacimiento.value) return;

        const nacimiento = new Date(fechaNacimiento.value);
        const hoy = new Date();

        let años = hoy.getFullYear() - nacimiento.getFullYear();

        const mes = hoy.getMonth() - nacimiento.getMonth();

        if (
            mes < 0 ||
            (mes === 0 && hoy.getDate() < nacimiento.getDate())
        ) {
            años--;
        }

        edad.value = años + ' años';

    }

    fechaNacimiento.addEventListener('change', calcularEdad);



    /*
    |--------------------------------------------------------------------------
    | GENERADOR HC
    |--------------------------------------------------------------------------
    */

    const hc = document.getElementById('hc');

    const nombre1 = document.getElementById('nombre1');
    const nombre2 = document.getElementById('nombre2');
    const nombre3 = document.getElementById('nombre3');

    const apellido_paterno = document.getElementById('apellido_paterno');
    const apellido_materno = document.getElementById('apellido_materno');

    const casada = document.getElementById('casada');
    const viuda = document.getElementById('viuda');



    function generarHC() {

        let codigo = [];


        /*
        |--------------------------------------------------------------------------
        | APELLIDOS
        |--------------------------------------------------------------------------
        */

        if (apellido_paterno.value.length > 0) {
            codigo.push(apellido_paterno.value[0].toUpperCase());
        }

        if (apellido_materno.value.length > 0) {
            codigo.push(apellido_materno.value[0].toUpperCase());
        }


        /*
        |--------------------------------------------------------------------------
        | CASADA
        |--------------------------------------------------------------------------
        */

        if (casada.value.length >= 4) {
            codigo.push(casada.value[3].toUpperCase());
        }


        /*
        |--------------------------------------------------------------------------
        | VIUDA
        |--------------------------------------------------------------------------
        */

        if (viuda.value.length >= 9) {
            codigo.push(viuda.value[8].toUpperCase());
        }


        /*
        |--------------------------------------------------------------------------
        | NOMBRES
        |--------------------------------------------------------------------------
        */

        if (nombre1.value.length > 0) {
            codigo.push(nombre1.value[0].toUpperCase());
        }

        if (nombre2.value.length > 0) {
            codigo.push(nombre2.value[0].toUpperCase());
        }

        if (nombre3.value.length > 0) {
            codigo.push(nombre3.value[0].toUpperCase());
        }


        /*
        |--------------------------------------------------------------------------
        | FECHA NACIMIENTO
        |--------------------------------------------------------------------------
        */

        if (fechaNacimiento.value) {

            let fecha = fechaNacimiento.value;

            // yyyy-mm-dd

            let año = fecha.substring(2, 4);

            let mes = fecha.substring(5, 7);

            let dia = fecha.substring(8, 10);

            codigo.push('-');
            codigo.push(dia);

            codigo.push('-');
            codigo.push(mes);

            codigo.push('-');
            codigo.push(año);

        }


        /*
        |--------------------------------------------------------------------------
        | RESULTADO
        |--------------------------------------------------------------------------
        */

        hc.value = codigo.join('');

    }



    /*
    |--------------------------------------------------------------------------
    | EVENTOS
    |--------------------------------------------------------------------------
    */

    const campos = [

        nombre1,
        nombre2,
        nombre3,

        apellido_paterno,
        apellido_materno,

        casada,
        viuda,

        fechaNacimiento

    ];


    campos.forEach(campo => {

        campo.addEventListener('keyup', generarHC);

        campo.addEventListener('change', generarHC);

    });

});
document.addEventListener('DOMContentLoaded', () => {

    /*
    |--------------------------------------------------------------------------
    | EDAD
    |--------------------------------------------------------------------------
    */

    const fechaNacimiento =
        document.getElementById('fecha_nacimiento');

    const edad =
        document.getElementById('edad');

    fechaNacimiento.addEventListener('change', function () {

        const nacimiento = new Date(this.value);

        const hoy = new Date();

        let años =
            hoy.getFullYear() -
            nacimiento.getFullYear();

        const mes =
            hoy.getMonth() -
            nacimiento.getMonth();

        if (
            mes < 0 ||
            (mes === 0 &&
             hoy.getDate() < nacimiento.getDate())
        ) {
            años--;
        }

        edad.value = años + ' años';

    });


    /*
    |--------------------------------------------------------------------------
    | GENERAR HC
    |--------------------------------------------------------------------------
    */

    const camposHC = [
        'nombre1',
        'nombre2',
        'nombre3',
        'apellido_paterno',
        'apellido_materno',
        'casada',
        'viuda',
        'fecha_nacimiento'
    ];

    camposHC.forEach(id => {

        const campo = document.getElementById(id);

        campo.addEventListener('keyup', generarHC);

        campo.addEventListener('change', generarHC);

    });

    function generarHC() {

        const nombre1 =
            document.getElementById('nombre1').value;

        const nombre2 =
            document.getElementById('nombre2').value;

        const nombre3 =
            document.getElementById('nombre3').value;

        const apaterno =
            document.getElementById('apellido_paterno').value;

        const amaterno =
            document.getElementById('apellido_materno').value;

        const casada =
            document.getElementById('casada').value;

        const viuda =
            document.getElementById('viuda').value;

        const fecha =
            document.getElementById('fecha_nacimiento').value;

        let hc = '';

        if (apaterno[0]) hc += apaterno[0];
        if (amaterno[0]) hc += amaterno[0];
        if (casada[3]) hc += casada[3];
        if (viuda[8]) hc += viuda[8];
        if (nombre1[0]) hc += nombre1[0];
        if (nombre2[0]) hc += nombre2[0];
        if (nombre3[0]) hc += nombre3[0];

        if (fecha.length >= 10) {

            hc += '-';

            hc += fecha[8] + fecha[9];

            hc += '-';

            hc += fecha[5] + fecha[6];

            hc += '-';

            hc += fecha[2] + fecha[3];

        }

        document.getElementById('hc').value =
            hc.toUpperCase();

    }


    /*
    |--------------------------------------------------------------------------
    | VALIDAR CARNET
    |--------------------------------------------------------------------------
    */

    const carnet =
        document.getElementById('carnet');

    const formulario =
        document.getElementById('formulario_paciente');

    const campos =
        formulario.querySelectorAll(
            'input, select, textarea, button'
        );

    carnet.addEventListener('change', async function () {

        const valor = this.value.trim();

        if (valor.length < 3) {
            return;
        }

        const response =
            await fetch('/validar-carnet/' + valor);

        const data =
            await response.json();

        if (data.existe) {

            alert(
                'EL CARNET YA EXISTE'
            );

            campos.forEach(campo => {

                if (campo.id !== 'carnet') {

                    campo.disabled = true;

                }

            });

        } else {

            alert(
                'CARNET DISPONIBLE'
            );

            campos.forEach(campo => {

                campo.disabled = false;

            });

        }

    });

});