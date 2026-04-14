import { ref } from 'vue'
import axiosClient from '@/axios'

export function useItineraryAi() {
    // ── Reactive state ────────────────────────────────────────────────────────
    const selectedPlaceIds = ref([])
    const startTime        = ref('08:00')
    const preferences      = ref('')
    const itinerary        = ref(null)
    const itineraryId      = ref(null)
    const loading          = ref(false)
    const error            = ref(null)

    // ── togglePlace ───────────────────────────────────────────────────────────
    function togglePlace(id) {
        const idx = selectedPlaceIds.value.indexOf(id)
        if (idx === -1) {
            selectedPlaceIds.value.push(id)
        } else {
            selectedPlaceIds.value.splice(idx, 1)
        }
    }

    // ── generateItinerary ─────────────────────────────────────────────────────
    /**
     * @param {boolean} save  Pass true to hit the auth-protected /save route,
     *                        which persists the itinerary for the logged-in user.
     */
    async function generateItinerary(save = false) {
        if (selectedPlaceIds.value.length === 0) return

        loading.value  = true
        error.value    = null
        itinerary.value = null
        itineraryId.value = null

        const endpoint = save
            ? '/api/itinerary/generate/save'
            : '/api/itinerary/generate'

        try {
            const payload = {
                place_ids:   selectedPlaceIds.value,
                start_time:  startTime.value,
            }
            if (preferences.value.trim()) {
                payload.preferences = preferences.value.trim()
            }

            const res = await axiosClient.post(endpoint, payload)

            itinerary.value   = res.data.itinerary
            itineraryId.value = res.data.itinerary_id ?? null
        } catch (err) {
            error.value = err.response?.data?.message
                ?? err.response?.data?.error
                ?? 'Something went wrong. Please try again.'
        } finally {
            loading.value = false
        }
    }

    // ── reset ─────────────────────────────────────────────────────────────────
    function reset() {
        selectedPlaceIds.value = []
        startTime.value        = '08:00'
        preferences.value      = ''
        itinerary.value        = null
        itineraryId.value      = null
        error.value            = null
    }

    return {
        selectedPlaceIds,
        startTime,
        preferences,
        itinerary,
        itineraryId,
        loading,
        error,
        togglePlace,
        generateItinerary,
        reset,
    }
}
