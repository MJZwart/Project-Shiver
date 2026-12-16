import {defineConfig, presetWind3, presetAttributify, presetTypography} from 'unocss';

export default defineConfig({
    presets: [presetWind3(), presetAttributify(), presetTypography()],
    shortcuts: {
        'card': 'bg-white bg-opacity-03 rounded-xl shadow p-4',
        'gradient-primary': 'bg-gradient-to-r from-palette-blue-6 to-palette-orange-6 shadow-inner',
        'big-button': 'py-3 px-6 rounded-lg bg-gradient-to-br from-palette-orange-5 to-palette-blue-5 shadow-inner shadow-md font-size-lg c-palette-yellow-2 font-bold border-solid border-3 border-palette-yellow-4 hover:to-palette-blue-4 hover:c-palette-yellow-1 hover:border-palette-yellow-3 transition duration-0',
    },
    theme: {
        colors: {
            red: '#FF4281',
            green: '#00bd7e',
            // highlight: '#646cff',
            palette: {
                green: {
                    1: '#BDFDDE',
                    2: '#46E4A8',
                    3: '#37B987',
                    4: '#2A936B',
                    5: '#1C6B4D',
                    6: '#0E432F',
                    7: '#031F13',
                },
                purple: {
                    1: '#F2E7FB',
                    2: '#D7B5F2',
                    3: '#BD80E9',
                    4: '#A646E2',
                    5: '#7A31A7',
                    6: '#4D1C6B',
                    7: '#240935',
                },
                yellow: {
                    1: '#FADEB5',
                    2: '#EDAF49',
                    3: '#BE9C39',
                    4: '#956D2B',
                    5: '#6B4D1C',
                    6: '#402D0D',
                    7: '#1A1003',
                },
                orange: {
                    1: '#FCDFCD',
                    2: '#F8AA76',
                    3: '#DF7B2D',
                    4: '#B16021',
                    5: '#804415',
                    6: '#4F2809',
                    7: '#230E02',
                },
                blue: {
                    1: '#C2DFFB',
                    2: '#7ABBF7',
                    3: '#2E96E6',
                    4: '#2274B4',
                    5: '#155180',
                    6: '#082E4C',
                    7: '#010F1D',
                },
                grey: {
                    1: '#EDEFF0',
                    2: '#C2C9CC',
                    3: '#9BA3A8',
                    4: '#7B8285',
                    5: '#595F61',
                    6: '#383B3D',
                    7: '#191B1C',
                },
            }
        }
    },
    // Necessary for the dynamic classes
    safelist: [
        () => { // These two are for the paw placement
            return Array.from({ length: 1920 }, (_, i) => `left-${i}px`)
        },        
        () => {
            return Array.from({ length: 1920 }, (_, i) => `top-${i}px`)
        }
    ]
});