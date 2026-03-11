import './bootstrap';
import store from './store.js';
import { createApp } from 'vue';
import { createStore } from 'vuex';


import Floor from './components/backend/Floor.vue';
import Room from './components/backend/Room.vue';
import MainSlider from './components/frontend/MainSlider.vue';
import LuxuryRoom from './components/frontend/LuxuryRoom.vue';
import RelaxPlace from './components/frontend/RelaxPlace.vue';
import RoomBookingHistory from './components/backend/RoomBookingHistory.vue';
import TodayRoomBookingHistory from './components/backend/TodayRoomBookingHistory.vue';




const app = createApp({

    components:{
        
        MainSlider,
        LuxuryRoom,
        RelaxPlace,
        Room,
        Floor,
        RoomBookingHistory,
        TodayRoomBookingHistory,
    }

});

app.use(store);
app.mount('#app');
