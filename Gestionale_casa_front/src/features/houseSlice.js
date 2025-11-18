// src/features/houseSlice.js
import { createSlice, createAsyncThunk } from '@reduxjs/toolkit'
import axiosClient from '../api/axiosClient'

export const fetchHouse = createAsyncThunk('house/fetch', async (id) => {
    const { data } = await axiosClient.get(`/api/houses/${id}`)
    return data
})

export const fetchHouses = createAsyncThunk('house/fetchAll', async () => {
    const { data } = await axiosClient.get('/api/houses')
    return data
})

const houseSlice = createSlice({
    name: 'house',
    initialState: { current: null, status: 'idle', error: null },
    reducers: {},
    extraReducers: (builder) => {
        builder
            /**
             * Fetch all houses
             */
            .addCase(fetchHouses.pending, (state) => { state.status = 'loading' })
            .addCase(fetchHouses.fulfilled, (state, action) => {
                state.status = 'succeeded'
                state.list = action.payload
            })
            .addCase(fetchHouses.rejected, (state, action) => {
                state.status = 'failed'
                state.error = action.error.message
                console.log('Errore fetching houses:', action.error);
            })
            /**
             * Fetch single house
             */
            .addCase(fetchHouse.pending, (state) => { state.status = 'loading' })
            .addCase(fetchHouse.fulfilled, (state, action) => {
                state.status = 'succeeded'
                state.current = action.payload
            })
            .addCase(fetchHouse.rejected, (state, action) => {
                state.status = 'failed'
                state.error = action.error.message
            })
    }
})

export default houseSlice.reducer