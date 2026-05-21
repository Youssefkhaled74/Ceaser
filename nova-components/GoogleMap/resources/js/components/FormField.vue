<template>
    <div>
        <label class="form-label" :for="field.name">{{ field.name }}</label>
        <input
            type="text"
            class="form-control"
            v-model="query"
            @input="searchPlaces"
            placeholder="Search for a place"
        />
        <ul v-if="places.length" class="list-group">
            <li
                v-for="place in places"
                :key="place.place_id"
                class="list-group-item"
                @click="selectPlace(place)"
                style="cursor: pointer"
            >
                {{ place.name }}
            </li>
        </ul>
        <input type="hidden" :value="selectedPlace" :name="field.attribute" />
    </div>
</template>

<script>
import axios from 'axios';

export default {
    props: ['resourceName', 'resourceId', 'field'],
    data() {
        return {
            query: '',
            places: [],
            selectedPlace: null,
        };
    },
    methods: {
        async searchPlaces() {
            if (this.query.length < 3) {
                this.places = [];
                return;
            }

            try {
                const response = await axios.get(`/api/Search_location?query=${this.query}`);
                this.places = response.data.results || [];
            } catch (error) {
                console.error("Error fetching places:", error);
            }
        },
        selectPlace(place) {
            this.selectedPlace = place.name;
            this.query = place.name;
            this.places = [];
        },
    },
};
</script>

<style scoped>
/* Add any necessary styling */
</style>
