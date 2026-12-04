import { motion } from "framer-motion";

interface FloatingOrbProps {
  className?: string;
  color?: "primary" | "accent" | "secondary";
  size?: "sm" | "md" | "lg" | "xl";
  delay?: number;
}

const sizeMap = {
  sm: "w-24 h-24",
  md: "w-40 h-40",
  lg: "w-64 h-64",
  xl: "w-96 h-96",
};

const colorMap = {
  primary: "from-primary/20 to-primary/5",
  accent: "from-accent/25 to-accent/5",
  secondary: "from-secondary/20 to-secondary/5",
};

export const FloatingOrb = ({
  className = "",
  color = "primary",
  size = "md",
  delay = 0,
}: FloatingOrbProps) => (
  <motion.div
    className={`absolute rounded-full bg-gradient-radial ${colorMap[color]} ${sizeMap[size]} blur-3xl ${className}`}
    animate={{
      y: [0, -30, 0],
      x: [0, 15, 0],
      scale: [1, 1.1, 1],
      opacity: [0.6, 0.8, 0.6],
    }}
    transition={{
      duration: 8,
      repeat: Infinity,
      ease: "easeInOut",
      delay,
    }}
  />
);

interface GlowingDotProps {
  className?: string;
  color?: "accent" | "primary" | "white";
  size?: "sm" | "md" | "lg";
}

const dotSizeMap = {
  sm: "w-1.5 h-1.5",
  md: "w-2.5 h-2.5",
  lg: "w-4 h-4",
};

const dotColorMap = {
  accent: "bg-accent shadow-accent/50",
  primary: "bg-primary shadow-primary/50",
  white: "bg-white shadow-white/50",
};

export const GlowingDot = ({
  className = "",
  color = "accent",
  size = "md",
}: GlowingDotProps) => (
  <motion.div
    className={`rounded-full ${dotSizeMap[size]} ${dotColorMap[color]} shadow-lg ${className}`}
    animate={{
      scale: [1, 1.3, 1],
      opacity: [0.6, 1, 0.6],
    }}
    transition={{
      duration: 2.5,
      repeat: Infinity,
      ease: "easeInOut",
    }}
  />
);

export const FloatingParticles = ({ count = 6 }: { count?: number }) => {
  const particles = Array.from({ length: count }, (_, i) => ({
    id: i,
    x: Math.random() * 100,
    y: Math.random() * 100,
    size: Math.random() * 3 + 1,
    delay: Math.random() * 5,
    duration: Math.random() * 5 + 5,
  }));

  return (
    <div className="absolute inset-0 overflow-hidden pointer-events-none">
      {particles.map((particle) => (
        <motion.div
          key={particle.id}
          className="absolute rounded-full bg-accent/40"
          style={{
            left: `${particle.x}%`,
            top: `${particle.y}%`,
            width: particle.size,
            height: particle.size,
          }}
          animate={{
            y: [0, -40, 0],
            opacity: [0, 0.8, 0],
          }}
          transition={{
            duration: particle.duration,
            repeat: Infinity,
            delay: particle.delay,
            ease: "easeInOut",
          }}
        />
      ))}
    </div>
  );
};

interface AnimatedGradientBorderProps {
  children: React.ReactNode;
  className?: string;
}

export const AnimatedGradientBorder = ({
  children,
  className = "",
}: AnimatedGradientBorderProps) => (
  <div className={`relative p-[2px] rounded-2xl overflow-hidden ${className}`}>
    <motion.div
      className="absolute inset-0 bg-gradient-to-r from-primary via-accent to-secondary"
      animate={{
        rotate: [0, 360],
      }}
      transition={{
        duration: 8,
        repeat: Infinity,
        ease: "linear",
      }}
      style={{ transformOrigin: "center center" }}
    />
    <div className="relative bg-background rounded-2xl">{children}</div>
  </div>
);

export const ShimmerEffect = ({ className = "" }: { className?: string }) => (
  <motion.div
    className={`absolute inset-0 ${className}`}
    style={{
      background:
        "linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent)",
    }}
    animate={{
      x: ["-100%", "100%"],
    }}
    transition={{
      duration: 2,
      repeat: Infinity,
      repeatDelay: 3,
      ease: "easeInOut",
    }}
  />
);

export default FloatingOrb;
