{{--
    Инициализация режима фокусировки (Focus Mode) и защита от стартовых анимаций (FOUC).
    Выполняется синхронно в <head> до отрисовки страницы:
    1. Временно отключает CSS-переходы (no-transitions), чтобы элементы не дёргались при загрузке.
    2. Проверяет localStorage и сразу применяет класс is-focus-mode, если режим фокуса был активен.
    3. Снимает блокировку анимаций на следующем кадре отрисовки и после SPA-переходов Livewire. 
--}}
<script>
    document.documentElement.classList.add('no-transitions');
    if (localStorage.getItem('deploytask_focus_mode') === '1') {
        document.documentElement.classList.add('is-focus-mode');
    }

    requestAnimationFrame(() => {
        requestAnimationFrame(() => {
            document.documentElement.classList.remove('no-transitions');
        });
    });

    document.addEventListener('livewire:navigated', () => {
        requestAnimationFrame(() => {
            document.documentElement.classList.remove('no-transitions');
        });
    });
</script>
