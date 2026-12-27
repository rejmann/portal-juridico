type Debounced<Args extends unknown[]> = {
    (...args: Args): void;
    cancel(): void;
};

export function debounce<Args extends unknown[]>(
    callback: (...args: Args) => void,
    delay = 300,
): Debounced<Args> {
    let timer: number | undefined;

    const debounced = (...args: Args): void => {
        clearTimeout(timer);
        timer = setTimeout(() => callback(...args), delay);
    };

    return Object.assign(debounced, { cancel: () => clearTimeout(timer) });
}
