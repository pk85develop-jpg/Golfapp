<script setup>
import { ref, onMounted } from 'vue';

const holes = ref([]);
const total = ref(null);
const error = ref('');

const csrf = document.querySelector(
    'meta[name="csrf-token"]'
)?.content;

async function loadHoles() {
    try {
        const response = await fetch('/golf');

        if (!response.ok) throw new Error('Kunde inte hämta hålen');

        holes.value = await response.json();
    } catch (e) {
        error.value = e.message;
    }
}

async function mark(hole) {
    try {
        const response = await fetch(`/golf/${hole.number}/mark`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrf
            },
            body: JSON.stringify({
                strokes: hole.strokes
            })
        });

        if (!response.ok) throw new Error('Kunde inte spara slag');

        total.value = null;
    } catch (e) {
        error.value = e.message;
    }
}

async function sum() {
    try {
        const response = await fetch('/golf/sum');

        if (!response.ok) throw new Error('Kunde inte summera');

        const data = await response.json();

        total.value = data.total;
    } catch (e) {
        error.value = e.message;
    }
}

onMounted(loadHoles);
</script>

<template>
    <main>
        <h1>Golfhålräknare</h1>

        <div v-for="hole in holes" :key="hole.number">
            <label>
                Hål {{ hole.number }}

                <input
                    v-model.number="hole.strokes"
                    type="number"
                    min="1"
                    max="99"
                />
            </label>

            <button @click="mark(hole)">
                Registrera
            </button>
        </div>

        <button @click="sum">
            Summera slag
        </button>

        <h2 v-if="total !== null">
            Totalt: {{ total }} slag
        </h2>

        <p v-if="error">{{ error }}</p>
    </main>
</template>
