import Alpine from 'alpinejs'
window.Alpine = Alpine

document.addEventListener('alpine:init', () => {
    Alpine.store('tab', {
        current: 'statistic'
    })
})
Alpine.start()
console.log(Alpine.store('tab').current)