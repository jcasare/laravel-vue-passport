import { defineStore } from "pinia";
import api from "../axios";

export const useAuthStore = defineStore('auth', {
    state: () => ({
        user: null,
        token: localStorage.getItem('token') || null
    }),
    getters: {
        isLoggedIn: (state) => !!state.user && !!state.token
    },

    actions: {
        setUser(response) {
            this.user = response.user ?? null;
            this.token = response.token ?? null;
            if(this.token) {
                localStorage.setItem('token', this.token);
            } else {
                localStorage.removeItem('token');
            }
        },

        async fetchUser() {
            try {
                const response = await api.get('/user');
                this.user = response.data;
            } catch (error) {
                console.log(error);
                this.user = null;
                this.token = null;
                throw error;
            }
        },

        async logout(){
            try {
                if(!this.token) return;
                await api.post('/logout');
                localStorage.removeItem('token');
                this.user = null;
                this.token = null;
            } catch (error) {
                console.log(error);
                throw error;
            }
        }
    }
})