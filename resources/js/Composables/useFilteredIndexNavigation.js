import { onUnmounted, ref } from 'vue';
import { router } from '@inertiajs/vue3';

export function useFilteredIndexNavigation({
    routeName,
    params,
    only = [],
    debounceMs = 250,
}) {
    let timeout;
    const isNavigating = ref(false);

    const performVisit = () => {
        clearTimeout(timeout);

        router.get(route(routeName), params(), {
            preserveState: true,
            preserveScroll: true,
            replace: true,
            only,
            onStart: () => {
                isNavigating.value = true;
            },
            onFinish: () => {
                isNavigating.value = false;
            },
        });
    };

    const debouncedVisit = () => {
        clearTimeout(timeout);
        timeout = setTimeout(performVisit, debounceMs);
    };

    onUnmounted(() => {
        clearTimeout(timeout);
    });

    return {
        isNavigating,
        performVisit,
        debouncedVisit,
    };
}
