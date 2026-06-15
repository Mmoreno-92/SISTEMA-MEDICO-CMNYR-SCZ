/*
|--------------------------------------------------------------------------
| BUSCAR PACIENTE POR CARNET
|--------------------------------------------------------------------------
*/

document.getElementById('buscar_carnet')
?.addEventListener('change', function () {

    let carnet = this.value;

    if(carnet == '')
    {
        return;
    }

    fetch(`/agenda/buscar-paciente/${carnet}`)

    .then(response => response.json())

    .then(data => {

        if(data.success)
        {
            document.getElementById('paciente_id').value =
                data.paciente.id;

            document.getElementById('carnet').value =
                data.paciente.carnet;

            document.getElementById('nombre_completo').value =
                data.paciente.nombre_completo;

            document.getElementById('seguro').value =
                data.paciente.seguro;

            document.getElementById('edad').value =
                data.paciente.edad;

            document.getElementById('sexo').value =
                data.paciente.sexo;

            document.getElementById('his').value =
                data.paciente.his;
        }
        else
        {
            alert('Paciente no encontrado');

            limpiarPaciente();
        }

    });

});

/*
|--------------------------------------------------------------------------
| LIMPIAR PACIENTE
|--------------------------------------------------------------------------
*/

function limpiarPaciente()
{
    document.getElementById('paciente_id').value = '';

    document.getElementById('carnet').value = '';

    document.getElementById('nombre_completo').value = '';

    document.getElementById('seguro').value = '';

    document.getElementById('edad').value = '';

    document.getElementById('sexo').value = '';

    document.getElementById('his').value = '';
}

/*
|--------------------------------------------------------------------------
| FILTRAR RECURSOS POR SERVICIO
|--------------------------------------------------------------------------
*/

document.getElementById('servicio_id')
?.addEventListener('change', function () {

    let servicio = this.value;

    let recursos =
        document.querySelectorAll('#recurso_id option');

    document.getElementById('recurso_id').value = '';

    recursos.forEach(option => {

        if(option.value == '')
        {
            option.hidden = false;
            return;
        }

        option.hidden =
            option.dataset.servicio != servicio;
    });

});

/*
|--------------------------------------------------------------------------
| FILTRAR PRESTACIONES POR RECURSO
|--------------------------------------------------------------------------
*/

document.getElementById('recurso_id')
?.addEventListener('change', function () {

    let recurso = this.value;

    let prestaciones =
        document.querySelectorAll('#prestacion_id option');

    document.getElementById('prestacion_id').value = '';

    prestaciones.forEach(option => {

        if(option.value == '')
        {
            option.hidden = false;
            return;
        }

        option.hidden =
            option.dataset.recurso != recurso;
    });

});








document.addEventListener('DOMContentLoaded', function () {

    /*
    |--------------------------------------------------------------------------
    | BUSCAR PACIENTE
    |--------------------------------------------------------------------------
    */

    const btnBuscarPaciente =
        document.getElementById('btnBuscarPaciente');

    btnBuscarPaciente.addEventListener('click', function () {

        const carnet =
            document.getElementById('buscar_carnet').value;

        if (carnet == '')
        {
            alert('Ingrese el CI del paciente');
            return;
        }

        fetch('/agenda/buscar-paciente/' + carnet)

        .then(response => response.json())

        .then(data => {

            if (!data.success)
            {
                alert('Paciente no encontrado');
                return;
            }

            document.getElementById('paciente_id').value =
                data.paciente.id;

            document.getElementById('carnet').value =
                data.paciente.carnet;

            document.getElementById('nombre_completo').value =
                data.paciente.nombre_completo;

            document.getElementById('seguro').value =
                data.paciente.seguro ?? '';

            document.getElementById('edad').value =
                data.paciente.edad;

            document.getElementById('sexo').value =
                data.paciente.sexo;

            document.getElementById('his').value =
                data.paciente.his ?? '';

        });

    });

    /*
    |--------------------------------------------------------------------------
    | SERVICIO -> PERSONALES Y RECURSOS
    |--------------------------------------------------------------------------
    */

    const servicioSelect =
        document.getElementById('servicio_id');

    servicioSelect.addEventListener('change', function () {

        const servicioId = this.value;

        /*
        |--------------------------------------------------------------------------
        | PERSONALES
        |--------------------------------------------------------------------------
        */

        fetch('/agenda/obtener-personales/' + servicioId)

        .then(response => response.json())

        .then(data => {

            let html =
                '<option value="">Seleccione</option>';

            data.forEach(personal => {

                html += `

                    <option value="${personal.id}">

                        ${personal.nombres}
                        ${personal.apellido_paterno ?? ''}

                    </option>

                `;

            });

            document.getElementById('personal_id').innerHTML =
                html;

        });

        /*
        |--------------------------------------------------------------------------
        | RECURSOS
        |--------------------------------------------------------------------------
        */

        fetch('/agenda/obtener-recursos/' + servicioId)

        .then(response => response.json())

        .then(data => {

            let html =
                '<option value="">Seleccione</option>';

            data.forEach(recurso => {

                html += `

                    <option value="${recurso.id}">

                        ${recurso.nombre}

                    </option>

                `;

            });

            document.getElementById('recurso_id').innerHTML =
                html;

        });

    });

    /*
    |--------------------------------------------------------------------------
    | RECURSO -> PRESTACIONES
    |--------------------------------------------------------------------------
    */

    const recursoSelect =
        document.getElementById('recurso_id');

    recursoSelect.addEventListener('change', function () {

        const recursoId = this.value;

        fetch('/agenda/obtener-prestaciones/' + recursoId)

        .then(response => response.json())

        .then(data => {

            let html =
                '<option value="">Seleccione</option>';

            data.forEach(prestacion => {

                html += `

                    <option value="${prestacion.id}">

                        ${prestacion.nombre}

                    </option>

                `;

            });

            document.getElementById('prestacion_id').innerHTML =
                html;

        });

    });

});