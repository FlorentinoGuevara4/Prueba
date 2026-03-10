<template>
    <div>
        <h1>Estudiantes</h1>
        <Link
            :href="route('student.create')"
            class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600"
        >
            Crear Estudiante
        </Link>

        <table class="mt-4 border-collapse border border-gray-300">
            <thead>
            <tr>
                <th class="border p-2">ID</th>
                <th class="border p-2">Código</th>
                <th class="border p-2">Nombre</th>
                <th class="border p-2">Email</th>
                <th class="border p-2">Semestre</th>
                <th class="border p-2">Facultad ID</th>
            </tr>
            </thead>
            <tbody>
            <tr v-for="student in students" :key="student.id">
                <td class="border p-2">{{ student.id }}</td>
                <td class="border p-2">{{ student.student_code }}</td>
                <td class="border p-2">{{ student.name }}</td>
                <td class="border p-2">{{ student.email }}</td>
                <td class="border p-2">{{ student.semester }}</td>
                <td class="border p-2">{{ student.faculty_id }}</td>
            </tr>
            </tbody>
        </table>
    </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3'

defineProps({
    students: Array
})
</script>
