import pagination from './pagination/index.ts'
import {InitObject} from "./types/types.ts";

const elements: InitObject[] = [pagination]

const init = () => {
    elements.forEach((element) => {
        element.init()}
    )
}
init()

