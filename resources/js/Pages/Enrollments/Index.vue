<template>

    <div>

        <div style="margin-bottom:20px;">
            <button @click="$router.push('/dashboard')">Dashboard</button>
            <button @click="$router.push('/dashboard/courses')">Courses</button>
            <button @click="$router.push('/dashboard/courses/create')">Crear Course</button>
            <button @click="$router.push('/dashboard/enrollments')">Enrollments</button>
            <button @click="$router.push('/dashboard/enrollments/create')">Crear Enrollment</button>
        </div>

        <h2>Enrollments</h2>

        <a href="/dashboard/enrollments/create">
            CREAR ENROLLMENT
        </a>

        <table border="1">

            <thead>
            <tr>
                <th>ESTUDIANTE</th>
                <th>CURSO</th>
                <th>PERIODO</th>
                <th>ESTADO</th>
            </tr>
            </thead>

            <tbody>

            <tr v-for="e in enrollments" :key="e.id">
                <td>{{ e.student }}</td>
                <td>{{ e.course }}</td>
                <td>{{ e.period }}</td>
                <td>{{ e.status }}</td>
            </tr>

            </tbody>

        </table>

    </div>

</template>

<script>
export default {

    data(){
        return{

            enrollments:[

                { id:1, student:"Tino Guevara", course:"Prog. Multiplataforma", period:"Segundo", status:"Activo"},
                { id:2, student:"Francisco Cruz", course:"Base de Datos", period:"Segundo", status:"Activo"},
                { id:3, student:"Milexcy Perez", course:"Redes 2", period:"Tercero", status:"Activo"},
                { id:4, student:"Mikel Romero", course:"Calculo 2", period:"Primero", status:"Activo"},
                { id:5, student:"Odry", course:"Matematica", period:"Primero", status:"Activo"},
                { id:6, student:"Laura", course:"Estadistica", period:"Segundo", status:"Activo"},
                { id:7, student:"Pedro", course:"Circuitos Logicos", period:"Segundo", status:"Activo"},
                { id:8, student:"Ledin", course:"Principios de Electronica", period:"Tercero", status:"Activo"},
                { id:9, student:"Sofia", course:"Desarrollo", period:"Primero", status:"Activo"},
                { id:10, student:"Jostin", course:"Matematica Discreta", period:"Tercero", status:"Activo"}

            ]

        }

    }

}
</script>
