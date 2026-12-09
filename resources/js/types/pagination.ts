export type PaginationLink = {
    url: string | null;
    label: string;
    active: boolean;
};

/** Laravel LengthAwarePaginator JSON shape. */
export type Paginated<T> = {
    data: T[];
    links: PaginationLink[];
    current_page: number;
    last_page: number;
    total: number;
    from: number | null;
    to: number | null;
};
