<script setup>
import { Link } from '@inertiajs/vue3'
</script>

<template>
    <v-app>
        <v-container class="text-center">

            <h1 class="mb-6">Este es Courses/Index.vue</h1>

            <v-row justify="center" align="center" class="gap-4">
                <v-col cols="auto">
                    <Link href="/courses/create">
                        <v-btn color="primary">Ir a /Create</v-btn>
                    </Link>
                </v-col>

                <v-col cols="auto">
                    <Link href="/courses/edit">
                        <v-btn color="secondary">Ir a /Edit</v-btn>
                    </Link>
                </v-col>
            </v-row>

        </v-container>
    </v-app>
</template>
