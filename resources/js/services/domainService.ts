import axios from 'axios';
import { route } from 'ziggy-js';

export interface Domain {
    id: string;
    name: string;
    description: string | null;
    progress_percent: number;
    completed_lessons: number;
    total_lessons: number;
}

export interface Lesson {
    id: string;
    name: string;
    description: string | null;
}

export interface Topic {
    id: string;
    name: string;
    description: string | null;
    progress: {
        completed_levels: number;
        total_levels: number;
    };
}

export interface Assessment {
    id: string;
    title: string;
    description: string | null;
    questions: AssessmentQuestion[];
}

export interface AssessmentQuestion {
    id: string;
    question: string;
    options: string[];
    correct_answer: string;
}

// Domain services
export const getDomains = async (courseId: string): Promise<Domain[]> => {
    const { data } = await axios.get<{ domains: Domain[] }>(route('api.courses.domains.index', { course: courseId }));
    return data.domains;
};

export const getDomain = async (courseId: string, domainId: string): Promise<Domain> => {
    const { data } = await axios.get<{ domain: Domain }>(route('api.courses.domains.show', { course: courseId, domain: domainId }));
    return data.domain;
};

// Lesson services
export const getLessonsByDomain = async (domainId: string): Promise<Lesson[]> => {
    const { data } = await axios.get<{ lessons: Lesson[] }>(route('admin.content.questions.lessons-by-domain', { domain: domainId }));
    return data.lessons;
};

// Topic services
export const getTopicsByLesson = async (lessonId: string): Promise<Topic[]> => {
    const { data } = await axios.get<{ topics: Topic[] }>(route('admin.content.questions.topics-by-lesson', { lesson: lessonId }));
    return data.topics;
};

// Assessment services
export const startAssessment = async (assessmentId: string): Promise<Assessment> => {
    const { data } = await axios.post<{ assessment: Assessment }>(route('api.assessments.start', { assessment: assessmentId }));
    return data.assessment;
};

export const submitAssessmentAnswer = async (
    assessmentId: string,
    questionId: string,
    answer: string
): Promise<{ correct: boolean; explanation: string | null }> => {
    const { data } = await axios.post<{ correct: boolean; explanation: string | null }>(
        route('api.assessments.answer', { assessment: assessmentId }),
         { question_id: questionId, answer }
    );
    return data;
};

export const completeAssessment = async (assessmentId: string): Promise<{
    score: number;
    total: number;
    results: AssessmentResult[];
}> => {
    const { data } = await axios.post<{ score: number; total: number; results: AssessmentResult[] }>(
        route('api.assessments.submit', { assessment: assessmentId })
    );
    return data;
};

export interface AssessmentResult {
    question_id: string;
    question: string;
    user_answer: string;
    correct_answer: string;
    is_correct: boolean;
}
