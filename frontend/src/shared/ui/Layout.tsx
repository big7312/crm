import type { CSSProperties, ReactNode } from 'react';

type StackProps = {
  children: ReactNode;
  gap?: string;
};

type ClusterProps = {
  children: ReactNode;
  gap?: string;
};

type SurfaceProps = {
  children: ReactNode;
  className?: string;
};

export function Stack({ children, gap }: StackProps) {
  return (
    <div className="ui-stack" style={{ '--stack-gap': gap } as CSSProperties}>
      {children}
    </div>
  );
}

export function Cluster({ children, gap }: ClusterProps) {
  return (
    <div className="ui-cluster" style={{ '--cluster-gap': gap } as CSSProperties}>
      {children}
    </div>
  );
}

export function Surface({ children, className = '' }: SurfaceProps) {
  return <section className={`ui-surface ${className}`.trim()}>{children}</section>;
}
