import pagination from './pagination/index.ts'
import icons from './icons/index.ts'
import {InitObject} from "./types/types.ts";

const elements: InitObject[] = [pagination, icons]

const init = () => {
    elements.forEach((element) => {
            element.init()
        }
    )
}
init()

