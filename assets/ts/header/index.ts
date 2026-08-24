import {InitObject} from "../types/types.ts";

const init = () => {
    window.addEventListener('pageshow', async (event) => {
        if (event.persisted) {
            try {
                const result = await fetch('/shop/cart/count')
                const count = (await result.json()).items
                updateHeaderCount(count);
            } catch (e) {
                console.log(e)
            }

        }
    });
}

export const updateHeaderCount = (count: number) => {
    const badge = document.querySelector('[data-cart-count] [data-badge]') as HTMLElement | null

    if (!badge || count === undefined) return;
    badge.innerText = count.toString()
}


const object: InitObject = {
    init
}
export default object;
