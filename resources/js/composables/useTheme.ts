import { ref, computed, watch } from 'vue'
import { usePage } from '@inertiajs/vue3'
import axios from 'axios'

export type Theme = 'light' | 'dark'
export type AdminTheme = 'light' | 'dark' | 'neo'

interface UiPreferences {
    theme: Theme
    admin_theme: AdminTheme
    sidebar_collapsed: boolean
    font_size: 'small' | 'medium' | 'large'
    animations_enabled: boolean
}

const defaultPreferences: UiPreferences = {
    theme: 'dark',
    admin_theme: 'light',
    sidebar_collapsed: false,
    font_size: 'medium',
    animations_enabled: true
}

// Bootstrap from localStorage immediately so isDark is correct before initializeTheme() is called.
// This prevents the watch({ immediate: true }) below from applying the wrong default on first mount.
function bootstrapFromLocalStorage(): UiPreferences {
    const prefs = { ...defaultPreferences }
    if (typeof localStorage !== 'undefined') {
        const t = localStorage.getItem('theme')
        if (t === 'light' || t === 'dark') prefs.theme = t
        const at = localStorage.getItem('adminTheme')
        if (at === 'light' || at === 'dark' || at === 'neo') prefs.admin_theme = at as AdminTheme
    }
    return prefs
}

// Create singleton state outside of the composable function
const globalState = {
    uiPreferences: ref<UiPreferences>(bootstrapFromLocalStorage()),
    isLoading: ref(false),
    isInitialized: ref(false)
}

// Use the global state
const uiPreferences = globalState.uiPreferences
const isLoading = globalState.isLoading
const isInitialized = globalState.isInitialized

export const useTheme = () => {
    const page = usePage()
    const user = computed(() => (page.props as any).auth?.user)
    
    const isDark = computed(() => uiPreferences.value.theme === 'dark')
    const isAdminDark = computed(() => uiPreferences.value.admin_theme === 'dark')

    const applyTheme = () => {
        const currentPath = window.location.pathname
        const isAdminPage = currentPath.startsWith('/admin')

        if (isAdminPage) {
            const adminTheme = uiPreferences.value.admin_theme
            document.documentElement.setAttribute('data-admin-theme', adminTheme)
            // Sync .dark class so ShadCN components (buttons, dropdowns) render correctly
            document.documentElement.classList.remove('dark', 'light')
            if (adminTheme === 'dark') {
                document.documentElement.classList.add('dark')
                document.documentElement.setAttribute('data-theme', 'dark')
            } else {
                document.documentElement.classList.remove('dark')
                document.documentElement.setAttribute('data-theme', 'light')
            }
        } else {
            const effectiveTheme = uiPreferences.value.theme
            document.documentElement.classList.remove('dark', 'light')
            if (effectiveTheme === 'dark') {
                document.documentElement.classList.add('dark')
                document.documentElement.setAttribute('data-theme', 'dark')
            } else {
                document.documentElement.classList.add('light')
                document.documentElement.setAttribute('data-theme', 'light')
            }
        }
    }

    const loadFromLocalStorage = () => {
        const savedTheme = localStorage.getItem('theme')
        if (savedTheme !== null) {
            uiPreferences.value.theme = savedTheme as Theme
        }

        const adminTheme = localStorage.getItem('adminTheme')
        if (adminTheme !== null) {
            uiPreferences.value.admin_theme = adminTheme as AdminTheme
        } else {
            // Migrate legacy 'adminDarkMode' boolean key
            const legacyDark = localStorage.getItem('adminDarkMode')
            if (legacyDark !== null) {
                uiPreferences.value.admin_theme = legacyDark === 'true' ? 'dark' : 'light'
            }
        }
    }

    const saveToLocalStorage = () => {
        localStorage.setItem('theme', uiPreferences.value.theme)
        localStorage.setItem('adminTheme', uiPreferences.value.admin_theme)
    }

    const fetchPreferences = async () => {
        // Only fetch from API if user is authenticated
        if (!user.value || !user.value.id) {
            loadFromLocalStorage()
            applyTheme()
            isInitialized.value = true
            return
        }
        
        try {
            isLoading.value = true
            const response = await axios.get('/api/profile/ui-preferences', {
                withCredentials: true
            })
            if (response.data.success) {
                uiPreferences.value = { ...defaultPreferences, ...response.data.data }
                saveToLocalStorage()
                applyTheme()
            }
        } catch (error) {
            // 401: not logged in for API. 404: wrong route / server mismatch — same fallback, quiet log.
            if (
                axios.isAxiosError(error) &&
                (error.response?.status === 401 || error.response?.status === 404)
            ) {
                console.warn('UI preferences API unavailable; using localStorage for theme')
            } else {
                console.warn('Failed to fetch UI preferences, using localStorage fallback:', error)
            }
            loadFromLocalStorage()
            applyTheme()
        } finally {
            isLoading.value = false
            isInitialized.value = true
        }
    }

    const updatePreferences = async (updates: Partial<UiPreferences>) => {
        // Update local state and localStorage immediately
        uiPreferences.value = { ...uiPreferences.value, ...updates }
        saveToLocalStorage()
        
        if ('theme' in updates || 'admin_theme' in updates) {
            applyTheme()
        }
        
        // Only sync to API if user is authenticated
        if (!user.value || !user.value.id) {
            return true
        }
        
        try {
            const response = await axios.patch('/api/profile/ui-preferences', updates, {
                withCredentials: true
            })
            if (response.data.success) {
                return true
            }
        } catch (error) {
            // Check if it's an authentication error
            if (axios.isAxiosError(error) && error.response?.status === 401) {
                console.warn('User not authenticated, theme preference saved to localStorage only')
            } else {
                console.error('Failed to sync UI preferences to server:', error)
            }
            // Don't fail - localStorage update already succeeded
            return true
        }
        
        return true
    }

    const toggleTheme = async (isAdmin = false) => {
        try {
            if (isAdmin) {
                const current = uiPreferences.value.admin_theme
                const next: AdminTheme = current === 'dark' ? 'light' : 'dark'
                await updatePreferences({ admin_theme: next })
            } else {
                const next: Theme = uiPreferences.value.theme === 'dark' ? 'light' : 'dark'
                await updatePreferences({ theme: next })
            }
        } catch (error) {
            console.error('[Theme Error] Failed to toggle theme:', error)
            const newTheme = uiPreferences.value.theme === 'dark' ? 'light' : 'dark'
            uiPreferences.value.theme = newTheme
            applyTheme()
            saveToLocalStorage()
        }
    }

    const setTheme = async (theme: AdminTheme, isAdmin = false) => {
        const updates: Partial<UiPreferences> = isAdmin
            ? { admin_theme: theme }
            : { theme }
        
        await updatePreferences(updates)
    }

    const initializeTheme = async () => {
        if (isInitialized.value) return
        
        // Apply defaults before localStorage overrides them below
        uiPreferences.value.theme = 'dark'
        uiPreferences.value.admin_theme = 'light'
        
        loadFromLocalStorage()
        applyTheme()
        
        // Check if current route is a public/diagnostic route
        const currentPath = window.location.pathname
        const isPublicRoute = currentPath.startsWith('/diagnostics') || 
                            currentPath === '/' || 
                            currentPath.startsWith('/info') ||
                            currentPath.startsWith('/legal')
        
        // Only fetch preferences if authenticated and not on public route
        if (typeof window !== 'undefined' && user.value && !isPublicRoute) {
            await fetchPreferences()
        } else {
            isInitialized.value = true
        }
    }

    watch(
        () => [uiPreferences.value.theme, uiPreferences.value.admin_theme],
        () => {
            applyTheme()
        },
        { immediate: true }
    )

    
    return {
        uiPreferences: computed(() => uiPreferences.value),
        isDark,
        isAdminDark,
        isLoading: computed(() => isLoading.value),
        isInitialized: computed(() => isInitialized.value),
        toggleTheme,
        setTheme,
        updatePreferences,
        fetchPreferences,
        initializeTheme,
        applyTheme
    }
}