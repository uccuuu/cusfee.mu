import { useEffect, useRef, type ReactNode } from 'react';

/**
 * Panel dari bawah (bottom sheet) di atas <dialog> bawaan browser:
 * fokus terkunci di dalam, Esc menutup, latar belakang tidak bisa diklik.
 */
export default function Sheet({ open, onClose, label, children }: { open: boolean; onClose: () => void; label: string; children: ReactNode }) {
    const ref = useRef<HTMLDialogElement>(null);

    useEffect(() => {
        const d = ref.current;
        if (!d) return;
        if (open && !d.open) d.showModal();
        if (!open && d.open) d.close();
    }, [open]);

    return (
        <dialog
            ref={ref}
            aria-label={label}
            onClose={onClose}
            onClick={(e) => e.target === ref.current && onClose()}
            className="sheet m-0 mt-auto max-h-[92svh] w-full max-w-none overflow-y-auto rounded-t-[24px] bg-oat p-0 text-espresso sm:m-auto sm:max-w-[480px] sm:rounded-[24px]"
        >
            {children}
        </dialog>
    );
}
