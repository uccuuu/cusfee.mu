export type Shop = {
    shop_name: string;
    address: string;
    opening_hours: string;
    instagram: string;
    tax_percent: string;
    service_percent: string;
};

export type Option = { id: number; name: string; extra_price: number };

export type OptionGroup = { id: number; name: string; type: 'single' | 'multiple'; is_required: boolean; options: Option[] };

export type Product = {
    id: number;
    name: string;
    slug: string;
    description: string | null;
    price: number;
    image: string | null;
    photo_type: 'drink' | 'food';
    label: 'habis' | 'baru' | 'best seller' | null;
    barista_note: string | null;
    is_available: boolean;
    option_groups?: OptionGroup[];
};

export type Category = { id: number; name: string; slug: string; photo_type: 'drink' | 'food'; products: Product[] };
