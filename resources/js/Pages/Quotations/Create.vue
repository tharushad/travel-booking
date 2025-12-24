<script setup>
import { ref, onMounted } from 'vue'
import { Head, useForm } from '@inertiajs/vue3'
import axios from 'axios'

const markets = ref([])
const agents = ref([])
const form = useForm({
    agent_id: '',
    customer_name: '',
    pax_adults: 1,
    pax_children: 0,
    arrival_date: '',
    departure_date: '',
    currency: 'USD',
    itinerary: []
})

const fetchMarkets = async () => {
    const response = await axios.get('/api/markets')
    markets.value = response.data
}

const fetchAgents = async (marketId) => {
    // In a real app, you'd filter by market on the backend or here
    // For now, fetching all agents, or filter if API supports it
    const response = await axios.get(`/api/agents?market_id=${marketId}`)
    // Assuming backend filters or we filter here:
    agents.value = response.data.filter(a => a.market_id == marketId)
}

onMounted(() => {
    fetchMarkets()
})

const submit = () => {
    form.post('/api/quotations', {
        onSuccess: () => alert('Quotation Created!'),
        onError: (errors) => console.error(errors)
    })
}
</script>

<template>
    <Head title="Create Quotation" />
    <div class="max-w-4xl mx-auto p-6 bg-white shadow-md rounded-lg mt-10">
        <h1 class="text-2xl font-bold mb-6">Create New Quotation</h1>

        <form @submit.prevent="submit" class="space-y-4">
            <!-- Market & Agent Selection -->
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium">Market</label>
                    <select class="w-full border rounded p-2" @change="fetchAgents($event.target.value)">
                        <option value="">Select Market</option>
                        <option v-for="market in markets" :key="market.id" :value="market.id">{{ market.name }}</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium">Travel Agent</label>
                    <select v-model="form.agent_id" class="w-full border rounded p-2">
                        <option value="">Select Agent</option>
                        <option v-for="agent in agents" :key="agent.id" :value="agent.id">{{ agent.name }}</option>
                    </select>
                </div>
            </div>

            <!-- Basic Details -->
            <div>
                <label class="block text-sm font-medium">Customer Name</label>
                <input v-model="form.customer_name" type="text" class="w-full border rounded p-2" />
            </div>

            <div class="grid grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium">Adults</label>
                    <input v-model="form.pax_adults" type="number" class="w-full border rounded p-2" />
                </div>
                <div>
                    <label class="block text-sm font-medium">Children</label>
                    <input v-model="form.pax_children" type="number" class="w-full border rounded p-2" />
                </div>
                <div>
                    <label class="block text-sm font-medium">Currency</label>
                    <select v-model="form.currency" class="w-full border rounded p-2">
                        <option value="USD">USD</option>
                        <option value="EUR">EUR</option>
                        <option value="GBP">GBP</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium">Arrival Date</label>
                    <input v-model="form.arrival_date" type="date" class="w-full border rounded p-2" />
                </div>
                <div>
                    <label class="block text-sm font-medium">Departure Date</label>
                    <input v-model="form.departure_date" type="date" class="w-full border rounded p-2" />
                </div>
            </div>

            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                Create Quotation
            </button>
        </form>
    </div>
</template>

