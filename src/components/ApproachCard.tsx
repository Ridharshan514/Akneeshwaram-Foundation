import { motion } from "framer-motion";

interface ApproachCardProps {
  icon: string;
  title: string;
  description: string;
  step: number;
  delay?: number;
}

const ApproachCard = ({ icon, title, description, step, delay = 0 }: ApproachCardProps) => {
  return (
    <motion.div
      initial={{ opacity: 0, y: 24 }}
      whileInView={{ opacity: 1, y: 0 }}
      viewport={{ once: true, margin: "-50px" }}
      transition={{ duration: 0.5, delay: delay / 1000 }}
      className="group relative"
    >
      {/* Card */}
      <div className="relative bg-card rounded-2xl p-6 lg:p-8 h-full border border-border/40 shadow-soft hover:shadow-elevated transition-all duration-500 hover:-translate-y-1">
        {/* Step Number - Top Right */}
        <div className="absolute -top-3 -right-3 w-8 h-8 rounded-full bg-primary text-primary-foreground text-sm font-bold flex items-center justify-center shadow-lg">
          {step}
        </div>
        
        {/* Icon */}
        <div className="w-14 h-14 lg:w-16 lg:h-16 rounded-2xl bg-gradient-to-br from-primary/10 to-accent/10 flex items-center justify-center mb-5 group-hover:scale-110 transition-transform duration-300">
          <span className="text-3xl lg:text-4xl">{icon}</span>
        </div>
        
        {/* Title */}
        <h3 className="text-lg lg:text-xl font-bold text-card-foreground mb-2 font-display group-hover:text-primary transition-colors">
          {title}
        </h3>
        
        {/* Description */}
        <p className="text-muted-foreground text-sm lg:text-base leading-relaxed">
          {description}
        </p>
      </div>
    </motion.div>
  );
};

export default ApproachCard;
