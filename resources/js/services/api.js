import axios from "../axios";

export async function apiRequest(url, options = {}) {
    try {
        const response = await axios(url, options);
        return response.data;
    } catch (error) {
        throw error;
    }
}