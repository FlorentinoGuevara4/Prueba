<template>

    <div>

        <div style="margin-bottom:20px;">
            <button @click="$router.push('/dashboard')">Dashboard</button>
            <button @click="$router.push('/dashboard/courses')">Courses</button>
            <button @click="$router.push('/dashboard/courses/create')">Crear Course</button>
            <button @click="$router.push('/dashboard/enrollments')">Enrollments</button>
            <button @click="$router.push('/dashboard/enrollments/create')">Crear Enrollment</button>
        </div>

        <h2>Cursos</h2>

        <button @click="$router.push('/dashboard/courses/create')">
            CREAR CURSOS
        </button>

        <table border="1">

            <thead>
            <tr>
                <th>NOMBRE</th>
                <th>CODIGO</th>
                <th>DESCRIPCION</th>
                <th>CREDITOS</th>
                <th>DOCENTE</th>
                <th>PERIODO</th>
                <th>CAPACIDAD</th>
                <th>ESTADO</th>
            </tr>
            </thead>

            <tbody>
            <tr v-for="c in courses" :key="c.code">
                <td>{{ c.name }}</td>
                <td>{{ c.code }}</td>
                <td>{{ c.description }}</td>
                <td>{{ c.credits }}</td>
                <td>{{ c.teacher }}</td>
                <td>{{ c.period }}</td>
                <td>{{ c.capacity }}</td>
                <td>{{ c.status }}</td>
            </tr>
            </tbody>

        </table>

    </div>

</template>

<script>
export default {

    data(){
        return{

            courses:[
                {name:"Prog. Multiplataforma",code:"INF101",description:"Intro",credits:4,teacher:"Tino Guevara",period:"Segundo",capacity:30,status:"Activo"},
                {name:"Base de Datos",code:"INF102",description:"SQL",credits:3,teacher:"Francisco Cruz",period:"Tercero",capacity:25,status:"Activo"},
                {name:"Redes 2",code:"INF103",description:"Redes 2",credits:3,teacher:"Milexcy Perez",period:"Segundo",capacity:35,status:"Activo"},
                {name:"Calculo 2",code:"INF104",description:"Derivadas",credits:4,teacher:"Mikel Romero",period:"Primero",capacity:30,status:"Activo"},
                {name:"Matematica",code:"MAT101",description:"General",credits:4,teacher:"Odry",period:"Primero",capacity:40,status:"Activo"},
                {name:"Estadistica",code:"EST101",description:"Datos",credits:3,teacher:"Laura",period:"Tercero",capacity:30,status:"Activo"},
                {name:"Circuitos Logicos",code:"WEB101",description:"Electronica",credits:2,teacher:"Pedro",period:"Segundo",capacity:25,status:"Activo"},
                {name:"Principios de Electronica",code:"SEC101",description:"Electronica",credits:3,teacher:"Ledin",period:"Tercero",capacity:20,status:"Activo"},
                {name:"Desarrollo",code:"IA101",description:"Laravel",credits:4,teacher:"Sofia",period:"Primero",capacity:20,status:"Activo"},
                {name:"Matematica Discreta",code:"COM101",description:"Logica",credits:4,teacher:"Jostin",period:"Tercero",capacity:15,status:"Activo"}
            ]

        }

    }

}
</script>
