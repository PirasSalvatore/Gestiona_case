import { createSlice, createAsyncThunk } from '@reduxjs/toolkit'
import axiosClient from '../api/axiosClient'

export const loginUser = createAsyncThunk(
    'auth/login',
    async ({ email, password }, { rejectWithValue }) => {
        try {
            const { data } = await axiosClient.post('/api/auth/login', { email, password })
            return data.user
        } catch (error) {
            return rejectWithValue(error.response?.data ?? { message: 'Errore di login' })
        }
    }
)

export const logoutUser = createAsyncThunk(
    'auth/logout',
    async (_, { rejectWithValue }) => {
        try {
            await axiosClient.post('/api/auth/logout')
            return null;
        } catch (error) {
            return rejectWithValue(error.response?.data ?? { message: 'Errore di login' })
        }
    }
)

export const fetchCurrentUser = createAsyncThunk(
    'auth/me',
    async (_, { rejectWithValue }) => {
        try {
            const { data } = await axiosClient.get('/api/me')
            //console.log('Fetched current user:', data);
            return data
        } catch (error) {
            return rejectWithValue(error.response?.data ?? { message: 'Sessione scaduta' })
        }
    }
)

const authSlice = createSlice({
    name: 'user',
    initialState: { current: null, status: 'idle', error: null },
    reducers: {

    },
    extraReducers: (builder) => {
        builder
            /** Login user */
            .addCase(loginUser.pending, (state) => {
                state.status = 'loading'
                state.error = null
            })
            .addCase(loginUser.fulfilled, (state, action) => {
                state.status = 'succeeded'
                state.current = action.payload
            })
            .addCase(loginUser.rejected, (state, action) => {
                state.status = 'failed'
                state.error = action.payload ?? action.error
            })
            /** Fetch current user */
            .addCase(fetchCurrentUser.pending, (state) => {
                state.status = 'loading'
            })
            .addCase(fetchCurrentUser.fulfilled, (state, action) => {
                state.status = 'succeeded'
                state.current = action.payload
            })
            .addCase(fetchCurrentUser.rejected, (state, action) => {
                state.status = 'failed'
                state.current = null
                state.error = action.payload ?? action.error
            })
            /** Logout user */
            .addCase(logoutUser.pending, (state) => {
                state.status = 'loading'
            })
            .addCase(logoutUser.fulfilled, (state) => {
                state.status = 'succeeded'
                state.current = null
                state.error = null
            })
            .addCase(logoutUser.rejected, (state, action) => {
                state.status = 'failed'
                state.error = action.payload ?? action.error
            })
    }
})

export default authSlice.reducer