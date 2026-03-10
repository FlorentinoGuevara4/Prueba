<template>

    <div>

        <div style="margin-bottom:20px;">
            <button @click="$router.push('/dashboard')">Dashboard</button>
            <button @click="$router.push('/dashboard/courses')">Courses</button>
            <button @click="$router.push('/dashboard/courses/create')">Crear Course</button>
            <button @click="$router.push('/dashboard/enrollments')">Enrollments</button>
            <button @click="$router.push('/dashboard/enrollments/create')">Crear Enrollment</button>
        </div>

        <h2>Crear Curso</h2>

        <form>

            <p>Nombre</p>
            <input type="text">

            <p>Codigo</p>
            <input type="text">

            <p>Descripcion</p>
            <input type="text">

            <p>Creditos</p>
            <input type="number">

            <p>Docente</p>
            <select>
                <option>Juan</option>
                <option>Maria</option>
                <option>Carlos</option>
            </select>

            <p>Periodo</p>
            <select>
                <option>Primero</option>
                <option>Segundo</option>
                <option>Tercero</option>
            </select>

            <p>Capacidad</p>
            <input type="number">

            <p>Estado</p>
            <select>
                <option>Activo</option>
                <option>Inactivo</option>
            </select>

            <br><br>

            <button>Guardar</button>

        </form>

    </div>

</template>

<script>
export default {}
</script>
