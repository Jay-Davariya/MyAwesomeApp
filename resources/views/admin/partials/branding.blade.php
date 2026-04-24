<script>
    tailwind.config = {
        theme: {
            extend: {
                colors: {
                    indigo: {
                        50: '#fff8f1',
                        100: '#ffecd9',
                        200: '#ffd8b3',
                        300: '#ffbd80',
                        400: '#ff9f4d',
                        500: '#ff821c', // Softened Brand Orange
                        600: '#e66a00',
                        700: '#bf5400',
                        800: '#994100',
                        900: '#733100',
                    },
                    brand: {
                        blue: '#1e40af',
                        orange: '#ff821c',
                    }
                },
                borderRadius: {
                    '3xl': '1.5rem',
                    '4xl': '2rem',
                }
            }
        }
    }
</script>
<style>
    /* Custom utility for the branded logo background if needed */
    .brand-glass {
        background: rgba(255, 255, 255, 0.05);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }
</style>
