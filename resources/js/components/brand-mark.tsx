import { cn } from '@/lib/utils';

/**
 * PRISM emblem by default. Resident portal may use the supplied Paknaan seal.
 * Decorative next to the visible "PRISM" wordmark, so alt is empty.
 */
export default function BrandMark({
    size = 64,
    className,
    variant = 'prism',
}: {
    size?: number;
    className?: string;
    variant?: 'prism' | 'paknaan';
}) {
    const source =
        variant === 'paknaan'
            ? '/images/paknaan-seal.png'
            : size > 64
              ? '/images/prism-emblem-320.png'
              : '/images/prism-emblem-128.png';

    return (
        <img
            src={source}
            width={size}
            height={size}
            alt=""
            className={cn('rounded-full object-cover', className)}
        />
    );
}
