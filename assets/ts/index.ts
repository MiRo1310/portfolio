import pagination from './pagination/index.ts'
import icons from './icons/index.ts'
import header from './header/index.ts'
import {InitObject} from "./types/types.ts";

const elements: InitObject[] = [pagination, icons, header]

const init = () => {
    elements.forEach((element) => {
            element.init()
        }
    )
}
init()

