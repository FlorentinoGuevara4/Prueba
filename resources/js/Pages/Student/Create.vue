<template>
    <div>
        <h1>Crear Estudiante</h1>
        <form @submit.prevent="submit">
            <input v-model="form.student_code" placeholder="Código" />
            <input v-model="form.name" placeholder="Nombre" />
            <input v-model="form.email" placeholder="Email" />
            <input v-model="form.semester" type="number" placeholder="Semestre" />
            <input v-model="form.faculty_id" type="number" placeholder="ID Facultad" />
            <button type="submit">Guardar</button>
        </form>
    </div>
</template>

<script setup>
import { reactive } from 'vue'
import { Inertia } from '@inertiajs/inertia'


const form = reactive({
    student_code: '',
    name: '',
    email: '',
    semester: '',
    faculty_id: ''
})

function submit() {
    Inertia.post(route('Student.store'), form)}



</script>
