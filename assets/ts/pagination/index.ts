import {InitObject} from "../types/types.ts";

function init(): void {
    window.addEventListener('popstate', async (event) => {
        const id = event.state.wrapperId as string | null
        if (!id) return;
        const el = document.getElementById(id)
        if (!el) return;
        await setResponse(el, window.location.href, false)
    })

    document.addEventListener('click', pageBtnClick)
    document.addEventListener('change', selectPerPageClick)

    const wrappers = document.querySelectorAll('[data-list-wrapper]')
    for (const wrapper of wrappers) {
        if (!wrapper.id) {
            console.warn("ID required for wrapper element to use pushState, ", wrapper)
        }
    }
}

function getWrapper(el: Element | null): Element | undefined | null {
    return el?.closest('[data-list-wrapper]')
}

async function selectPerPageClick(event: Event) {
    const selectPerPage = (event.target as Element).closest('[data-pagination-per-page]')
    const wrapper = getWrapper(selectPerPage)
    if (!wrapper || !selectPerPage) {
        return
    }
    const selectedPageItems = (event.target as HTMLElement)?.querySelector('option:checked')?.getAttribute('value')
    const route = wrapper.querySelector('[data-route]')?.getAttribute('data-route')
    const sort = wrapper.querySelector('[data-sort]')?.getAttribute('data-sort')
    // const selectedPageItems = wrapper.querySelector('[data-items-per-page]')?.getAttribute('data-items-per-page')

    if (!selectedPageItems || !route) {
        return
    }

    event.preventDefault();
    let href = `${route}?page=1&perPage=${selectedPageItems}`
    if (sort) {
        href += `&orderBy=${sort}`
    }
    await setResponse(wrapper, href)
}

async function pageBtnClick(event: PointerEvent) {
    const pageBtn = (event.target as Element).closest('[data-pagination-page]')
    let wrapper = getWrapper(pageBtn);

    if (!wrapper || !pageBtn) {
        return
    }

    event.preventDefault();

    const href = pageBtn.getAttribute('href');

    if (!href) {
        return;
    }

    await setResponse(wrapper, href)
}

async function setResponse(el: Element, href: string, pushState = true) {
    const response = await fetch(href, {headers: {'X-Requested-With': 'XMLHttpRequest'}});
    if (!response.ok) {
        console.error(await response.text())
        //TODO Error Toast?
        return
    }

    if (pushState && el.id) {
        window.history.pushState({wrapperId: el.id}, '', response.url);
    }

    el.outerHTML = await response.text();
}

const object: InitObject = {
    init
}
export default object;
