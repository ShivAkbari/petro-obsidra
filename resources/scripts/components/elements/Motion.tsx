import React from 'react';
import { motion, useReducedMotion } from 'framer-motion';

export const ObsidraPageTransition: React.FC<{ children: React.ReactNode; className?: string }> = ({
    children,
    className,
}) => {
    const prefersReduced = useReducedMotion();

    return (
        <motion.div
            className={className}
            initial={prefersReduced ? { opacity: 1 } : { opacity: 0, y: 8 }}
            animate={{ opacity: 1, y: 0 }}
            transition={{ duration: prefersReduced ? 0 : 0.22, ease: [0.22, 1, 0.36, 1] }}
        >
            {children}
        </motion.div>
    );
};

export const ObsidraCard: React.FC<{
    children: React.ReactNode;
    className?: string;
    style?: React.CSSProperties;
}> = ({ children, className, style }) => {
    const prefersReduced = useReducedMotion();

    return (
        <motion.div
            className={className}
            style={{
                backgroundColor: 'var(--obs-bg-card, #161616)',
                border: '1px solid var(--obs-border, #262626)',
                borderRadius: 'var(--obs-card-radius, 18px)',
                ...style,
            }}
            whileHover={prefersReduced ? undefined : { y: -2, borderColor: 'var(--obs-accent-highlight, #BCC8DA)' }}
            transition={{ duration: 0.16, ease: 'easeOut' }}
        >
            {children}
        </motion.div>
    );
};

export const ObsidraSkeleton: React.FC<{ className?: string; height?: string }> = ({
    className = '',
    height = 'h-20',
}) => (
    <div
        className={`animate-pulse rounded-2xl ${height} ${className}`}
        style={{
            backgroundColor: 'var(--obs-bg-card, #161616)',
            border: '1px solid var(--obs-border, #262626)',
        }}
    />
);
