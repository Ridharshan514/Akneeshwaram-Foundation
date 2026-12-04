import { motion } from "framer-motion";

interface PageHeaderProps {
  title: string;
  subtitle?: string;
  backgroundImage?: string;
}

const PageHeader = ({ title, subtitle, backgroundImage }: PageHeaderProps) => {
  return (
    <div className="relative h-[45vh] min-h-[320px] lg:min-h-[400px] flex items-center justify-center overflow-hidden">
      {/* Background Image - Mobile optimized */}
      {backgroundImage && (
        <>
          {/* Mobile: Better image positioning to show main content */}
          <div 
            className="absolute inset-0 lg:hidden"
            style={{
              backgroundImage: `url(${backgroundImage})`,
              backgroundSize: "cover",
              backgroundPosition: "center 25%",
            }}
          />
          {/* Desktop: Standard center positioning */}
          <div 
            className="absolute inset-0 hidden lg:block"
            style={{
              backgroundImage: `url(${backgroundImage})`,
              backgroundSize: "cover",
              backgroundPosition: "center",
            }}
          />
        </>
      )}
      
      {/* Fallback gradient if no image */}
      {!backgroundImage && (
        <div 
          className="absolute inset-0"
          style={{
            background: `linear-gradient(135deg, hsl(var(--secondary)), hsl(var(--secondary)))`,
          }}
        />
      )}
      
      {/* Gradient Overlays */}
      <div className="absolute inset-0 bg-gradient-to-t from-foreground/80 via-foreground/50 to-foreground/40" />
      <div className="absolute inset-0 bg-gradient-to-r from-primary/10 to-transparent" />
      
      {/* Bottom fade to content */}
      <div className="absolute bottom-0 left-0 right-0 h-32 bg-gradient-to-t from-background to-transparent" />
      
      {/* Content */}
      <div className="relative z-10 text-center px-6 pb-8">
        <motion.h1 
          className="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-extrabold text-primary-foreground tracking-tight font-display"
          initial={{ opacity: 0, y: 30 }}
          animate={{ opacity: 1, y: 0 }}
          transition={{ duration: 0.6 }}
          style={{ textShadow: "0 4px 30px rgba(0,0,0,0.5)" }}
        >
          {title}
        </motion.h1>
        {subtitle && (
          <motion.p
            className="mt-4 text-primary-foreground/80 text-base sm:text-lg lg:text-xl max-w-2xl mx-auto"
            initial={{ opacity: 0, y: 20 }}
            animate={{ opacity: 1, y: 0 }}
            transition={{ duration: 0.6, delay: 0.2 }}
          >
            {subtitle}
          </motion.p>
        )}
      </div>
    </div>
  );
};

export default PageHeader;
