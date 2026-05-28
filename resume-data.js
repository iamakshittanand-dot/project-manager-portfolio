// ═══════════════════════════════════════════════════════════════════════
// RESUME DATA - Akshit.PM Interactive Mode Data Layer
// ═══════════════════════════════════════════════════════════════════════

const RESUME_DATA = {
  // ─── PERSONAL INFO ───
  personal: {
    name: 'Akshit Anand',
    title: 'Technical Project Manager',
    subtitle: 'AI-Enabled Project Manager · Delivery Transformation Lead',
    email: 'iam.akshittanand@gmail.com',
    phone: '+91-8295864249',
    location: 'Chandigarh, India',
    availability: 'Open to full-time and consulting opportunities',
    summary: 'Technical Project Manager with 6+ years of experience in enterprise transformation programs, ITSM governance, operational excellence, and infrastructure modernization initiatives.'
  },

  // ─── RESUME SECTIONS ───
  sections: [
    {
      id: 'mission',
      title: 'Mission Brief',
      heading: 'I blend PM + AI to deliver smarter',
      summary: 'Project Coordinator in PM Office (PMO) with 6+ years in IT delivery and operations — supporting end-to-end project execution across planning, tracking, reporting, and stakeholder management.',
      features: [
        {
          icon: '🎯',
          title: 'Project Delivery & Execution',
          description: 'End-to-end project execution across planning, tracking, reporting, and stakeholder management with zero critical slippages.'
        },
        {
          icon: '🤖',
          title: 'AI + Automation Tooling',
          description: 'Blending Claude, n8n, Teams & Slack workflows, Julius.ai and Genspark.ai to eliminate manual work and deliver faster, smarter solutions.'
        },
        {
          icon: '📊',
          title: 'Dashboards & Custom Trackers',
          description: 'Known for high-visibility dashboards and Excel trackers — turning raw project data into decisions that leadership can act on.'
        },
        {
          icon: '🔗',
          title: 'Cross-functional Collaboration',
          description: 'Strong experience in stakeholder alignment, client communication, offshore coordination, and delivery governance across FinTech and IT domains.'
        }
      ]
    },
    {
      id: 'executive-summary',
      title: 'Executive Summary',
      heading: 'Leadership Overview',
      summary: 'Technical Project Manager with expertise in enterprise transformation programs, ITSM governance, operational excellence, and infrastructure modernization initiatives. Experienced in leading cross-functional teams, managing large-scale migrations, driving automation programs, and coordinating critical production operations across global fintech environments.'
    },
    {
      id: 'enterprise-projects',
      title: 'Enterprise Projects',
      heading: 'Transformation Projects',
      summary: 'Selected enterprise programs focused on migration, automation, resiliency, and operational stability — delivered with governance and measurable business outcomes.'
    },
    {
      id: 'governance-showcase',
      title: 'Platform Showcase',
      heading: 'Custom Project Governance Platform',
      summary: 'A custom-built project governance ecosystem designed to streamline enterprise project visibility, reporting, stakeholder management, and delivery tracking.'
    },
    {
      id: 'timeline',
      title: 'Career Timeline',
      heading: 'Operational History',
      summary: '6+ years of escalating impact across IT delivery, FinTech, PMO operations, and process automation.'
    },
    {
      id: 'projects',
      title: 'Active Projects',
      heading: 'Operational Projects & Initiatives',
      summary: 'Current and recent project portfolio showcasing execution across delivery, automation, and operational excellence.'
    },
    {
      id: 'ecosystem',
      title: 'Skills Ecosystem',
      heading: 'Skills & Technology Ecosystem',
      summary: 'Categorized technical and leadership skills powering enterprise delivery, governance, automation, monitoring, and reporting.'
    },
    {
      id: 'skills',
      title: 'Operating Stack',
      heading: 'Systems Capability',
      summary: 'The skills, tools, and certifications powering every delivery — straight from the field.'
    },
    {
      id: 'metrics',
      title: 'Impact Metrics',
      heading: 'Delivery Intelligence',
      summary: 'Quantified outcomes directly from project delivery — numbers that appear on the resume.'
    },
    {
      id: 'contact',
      title: 'Contact',
      heading: 'Engage Leadership',
      summary: 'Connect with Akshit for project opportunities, consulting, or strategic partnerships.'
    }
  ],

  // ─── ENTERPRISE PROJECTS ───
  projects: [
    {
      id: 'proj-splunk',
      title: 'Splunk → Datadog Enterprise Migration',
      subtitle: 'Migration · Observability · Cost Optimisation',
      tags: ['Governance', 'Migration', 'Cost Optimisation'],
      technologies: 'Splunk, Datadog, Jenkins, AWS',
      metrics: [
        { value: '400', label: 'Indexes Migrated' },
        { value: '4500', label: 'Knowledge Objects' },
        { value: '350K', label: 'Annual Savings' }
      ],
      description: 'Coordinated validation across multiple teams, managed stakeholder governance and reporting, conducted workshops and training sessions, and executed decommissioning of legacy infrastructure.',
      details: [
        'Migrated 400+ indexes and 4500+ knowledge objects with zero data loss.',
        'Shutdown of 8 legacy infra servers and rightsizing of monitoring footprint.',
        'Delivered cross-team validation plan, runbooks, and training workshops.'
      ],
      outcome: '~$350K annual cost optimisation'
    },
    {
      id: 'proj-ccb',
      title: 'CCB Lite Automation Initiative',
      subtitle: 'Onboarding · ServiceNow · Slack Integration',
      tags: ['Automation', 'Governance', 'Workflow'],
      technologies: 'ServiceNow, Slack, Python, Jenkins',
      metrics: [
        { value: '60', label: 'Days (old)' },
        { value: '3', label: 'Days (new)' },
        { value: '13', label: 'Validation (old)' }
      ],
      description: 'Reduced onboarding lifecycle dramatically and automated ServiceNow governance workflows with Slack-based operations and DevOps alignment.',
      details: [
        'Automated onboarding flows and reduced initial validation from days to minutes.',
        'Integrated ServiceNow governance with Slack-based operational workflows.',
        'Defined BRD/FRD/NFR and coordinated DevOps for deployment.'
      ],
      outcome: 'Onboarding cut from 60→3 days'
    },
    {
      id: 'proj-okta',
      title: 'Okta Resiliency & DR Program',
      subtitle: 'Resiliency · DR · Application Governance',
      tags: ['Resiliency', 'DR', 'Governance'],
      technologies: 'Okta, SSO, IAM, Audit Tools',
      metrics: [
        { value: '1600', label: 'Apps Governed' },
        { value: '1', label: 'Major DR Rollouts' }
      ],
      description: 'Governed resiliency validation and DR failover coordination for 1600+ applications, leading phased rollouts and audit evidence collection.',
      details: [
        'Coordinated DR failovers and evidence collection across business units.',
        'Validated resilience for 1600+ applications and tracked compliance artifacts.',
        'Coached stakeholders through phased production rollouts.'
      ],
      outcome: 'Phased production rollout & governance'
    },
    {
      id: 'proj-itsm',
      title: 'ITSM Infrastructure Stability Initiative',
      subtitle: 'ITSM · Incident & Problem Management · Vendor Coordination',
      tags: ['ITSM', 'Stability', 'Vendor Management'],
      technologies: 'ServiceNow, Splunk, Monitoring Tools',
      metrics: [
        { value: '0', label: 'Recurring Issues' }
      ],
      description: 'Led operational stabilization initiatives to improve incident/problem governance, coordinate vendor resolution, and uplift ITSM maturity.',
      details: [
        'Improved incident and problem management governance and SLAs.',
        'Coordinated vendor resolution processes and escalations.',
        'Delivered ITSM maturity uplift and reduced recurring infrastructure issues.'
      ],
      outcome: 'Improved governance & reduced repeat incidents'
    }
  ],

  // ─── SKILLS ───
  skills: [
    { name: 'Project Delivery & Execution', level: 'Expert', proficiency: 97 },
    { name: 'Project Planning, Tracking & Reporting', level: 'Expert', proficiency: 96 },
    { name: 'Risk, Issue & Escalation Management', level: 'Advanced', proficiency: 92 },
    { name: 'Stakeholder & Client Communication', level: 'Advanced', proficiency: 91 },
    { name: 'Process Optimisation & Documentation', level: 'Advanced', proficiency: 90 },
    { name: 'Custom Trackers & Excel Automation', level: 'Advanced', proficiency: 93 },
    { name: 'Delivery Metrics, Dashboards & Governance', level: 'Advanced', proficiency: 89 },
    { name: 'AI & Automation Tools Integration', level: 'Proficient', proficiency: 85 }
  ],

  // ─── TOOLS ───
  tools: [
    'JIRA', 'ClickUp', 'Asana', 'MS Excel', 'SharePoint', 'Confluence',
    'Claude (Dev)', 'Notion', 'NotebookLM', 'n8n', 'Genspark.ai', 'Julius.ai',
    'Lucidchart', 'Miro', 'ServiceNow', 'Slack', 'MS Teams', 'Workflow Auto.'
  ],

  // ─── CERTIFICATIONS ───
  certifications: [
    { name: 'PSPO I', issuer: 'Professional Scrum Product Owner', org: 'Scrum.org', color: 'cyan' },
    { name: 'ITIL 4 Foundation', issuer: 'IT Service Management', org: 'PeopleCert', color: 'amber' },
    { name: 'MS Excel Advanced', issuer: 'Data Analysis & Automation', org: 'Amity University', color: 'green' },
    { name: 'MS 900 Fundamentals', issuer: 'Microsoft 365 Fundamentals', org: 'Microsoft', color: 'purple' }
  ],

  // ─── EDUCATION ───
  education: [
    { degree: 'MBA in Information Technology', institution: 'Amity University', period: '2020–2022', details: 'Specialized in IT Project Management and Enterprise Systems' },
    { degree: 'B.Tech in Computer Science', institution: 'U.I.E.T, Panjab University, Chandigarh', period: '2015–2019', details: 'High Honors | JEE Mains Qualified | 95% C.B.S.E' }
  ],

  // ─── METRICS ───
  metrics: [
    { value: '40%+', label: 'Delivery Visibility Improved (RAID Trackers)' },
    { value: '100%', label: 'Reporting Accuracy Achieved' },
    { value: '30%', label: 'Onboarding Time Reduced (Documentation)' },
    { value: '1000%', label: 'Operational Throughput Gain (Basware)' }
  ],

  // ─── KEY STATS ───
  stats: [
    { value: '6+', label: 'Years Experience' },
    { value: '12+', label: 'Team Leadership (members)' },
    { value: '3+', label: 'Regions Coordinated' },
    { value: '10+', label: 'Enterprise Programs Delivered' }
  ]
};

// ═══════════════════════════════════════════════════════════════════════
// PREDEFINED Q&A - Recruiter Questions
// ═══════════════════════════════════════════════════════════════════════

const PREDEFINED_QA = [
  {
    id: 1,
    category: 'Delivery Leadership',
    question: 'Can you walk us through your largest project delivery and how you managed the team?',
    answer: 'My largest delivery was the Splunk to Datadog enterprise migration — a complex multi-module transformation involving 400+ indexes and 4500+ knowledge objects. I coordinated cross-functional teams, established governance frameworks, and delivered zero critical slippages. Key success factors: clear RACI charts, weekly stakeholder reviews, and comprehensive risk tracking.',
    related: 'Splunk → Datadog Enterprise Migration'
  },
  {
    id: 2,
    category: 'Agile & Execution',
    question: 'How do you approach project planning and execution?',
    answer: 'I follow a phased approach: (1) Chartering & requirements gathering, (2) Work breakdown with clear milestones, (3) Weekly execution tracking with RAID logs, (4) Bi-weekly stakeholder reviews, (5) Risk escalation when thresholds breach. I'm experienced with JIRA, ClickUp, and custom Excel trackers for visibility. Success = zero ambiguity + early escalation.',
    related: 'Project Planning, Tracking & Reporting'
  },
  {
    id: 3,
    category: 'Governance',
    question: 'Tell me about your experience with ITSM governance and operational stability.',
    answer: 'I led the ITSM Infrastructure Stability Initiative, implementing incident/problem management governance frameworks using ServiceNow. Achieved zero recurring critical issues by coordinating vendor resolution, improving SLAs, and establishing escalation protocols. Also drove Okta resiliency program governance for 1600+ applications with phased rollout coordination.',
    related: 'ITSM Infrastructure Stability Initiative'
  },
  {
    id: 4,
    category: 'Technical Understanding',
    question: 'How do you bridge the gap between technical teams and business stakeholders?',
    answer: 'I translate technical complexity into business language through dashboards, executive summaries, and clear metrics. Example: In the Datadog migration, I created trackers showing migration progress, cost impact ($350K savings), and infrastructure optimization. This helps leaders make informed decisions while keeping technical teams aligned on priorities.',
    related: 'Custom Trackers & Excel Automation'
  },
  {
    id: 5,
    category: 'Automation & Innovation',
    question: 'What\'s your approach to process automation and eliminating manual work?',
    answer: 'I use AI + automation stack (Claude, n8n, Slack workflows) to eliminate toil. Example: CCB Lite Automation cut onboarding from 60 days to 3 days via ServiceNow-Slack integration and DevOps automation. I also built Excel VBA dashboards and financial automation tools. Philosophy: If a task repeats, it should automate.',
    related: 'CCB Lite Automation Initiative'
  },
  {
    id: 6,
    category: 'Risk Management',
    question: 'Walk me through how you identify and manage project risks.',
    answer: 'I maintain RAID logs (Risks, Assumptions, Issues, Dependencies) updated weekly. Risk framework: (1) Identify during planning, (2) Assess likelihood/impact, (3) Assign owners & mitigation plans, (4) Escalate if SLA-breaching. In large migrations, I run pre-mortems and establish fallback procedures. Transparency with stakeholders is key — no surprises.',
    related: 'Risk, Issue & Escalation Management'
  },
  {
    id: 7,
    category: 'Stakeholder Management',
    question: 'How do you handle conflicting priorities across multiple stakeholders?',
    answer: 'I establish clear governance: (1) Weekly steering committees with RACI clarity, (2) Documented priority matrix with business impact metrics, (3) Regular 1-on-1s with key sponsors. In the Okta program, I coordinated 3 regions with competing priorities — success came through transparent reporting and phased rollout planning that addressed each region\'s concerns.',
    related: 'Okta Resiliency & DR Program'
  },
  {
    id: 8,
    category: 'Metrics & Reporting',
    question: 'How do you measure and communicate project success?',
    answer: 'I use balanced scorecard approach: (1) Delivery metrics (schedule/budget/scope), (2) Quality metrics (defects, SLAs), (3) Business outcomes (cost savings, throughput). Created dashboards showing 40%+ visibility improvement and 100% reporting accuracy. I report weekly to steering with green/amber/red status and escalate risks early.',
    related: 'Delivery Metrics, Dashboards & Governance'
  },
  {
    id: 9,
    category: 'Leadership Approach',
    question: 'How do you motivate and develop your team?',
    answer: 'I lead with clarity and empowerment: (1) Clear goals & ownership via RACI, (2) Regular feedback & recognition, (3) Skill-building opportunities via coaching, (4) Psychological safety for raising risks. I\'ve led 12+ member teams across regions. Success = team feels heard, understands why work matters, and has autonomy to execute.',
    related: 'Stakeholder & Client Communication'
  },
  {
    id: 10,
    category: 'Offshore Coordination',
    question: 'How do you manage offshore teams and global coordination?',
    answer: 'I use distributed governance: (1) Overlapping standups (9am IST + 6pm IST for US), (2) Asynchronous JIRA updates with clear documentation, (3) Weekly sync-ups recorded for context. In Datadog migration, I coordinated US, India, and APAC teams — success came through time-zone aware planning and clear escalation paths.',
    related: 'Splunk → Datadog Enterprise Migration'
  },
  {
    id: 11,
    category: 'Process Optimization',
    question: 'Give an example of process improvement you\'ve led.',
    answer: 'CCB Lite Automation: Reduced onboarding from 60 days → 3 days via automation. Analyzed workflow bottlenecks, identified 13 validation steps that could automate, built ServiceNow-Slack-Jenkins pipeline. Outcome: 95% faster onboarding, 0 manual touchpoints. Measured RoI: 2-week payback on automation investment.',
    related: 'CCB Lite Automation Initiative'
  },
  {
    id: 12,
    category: 'Continuous Improvement',
    question: 'How do you stay current with new PM methodologies and tools?',
    answer: 'I invest in certifications (PSPO I, ITIL 4 Foundation), experiment with emerging tools (Claude, n8n, Julius.ai), and contribute to PM communities. Recently integrated AI into project dashboards and workflows — exploring ways to augment team capabilities. I believe in continuous learning and translating innovation into team delivery.',
    related: 'AI & Automation Tools Integration'
  }
];

// Make data available globally
window.RESUME_DATA = RESUME_DATA;
window.PREDEFINED_QA = PREDEFINED_QA;
