export type Metadata = {
    page: number
    perPage: number
    totalPages: number
    totalItems: number
}

export type Paginador<T> = {
    data: T[]
    metadata: Metadata
}
