import type { PBQCheckboxItem, PBQComponentType, PBQOption, PBQRadioButton } from '@/types/pbq';

export interface BuilderComponent {
    id: string;
    type: PBQComponentType | string;
    label: string;
    description: string;
    position: { x: number; y: number };
    size: { width: number; height: number };
    slots: number;
    correct_answers: string[];
    scorable?: boolean;
    label_above?: boolean;
    card?: boolean;
    chip_display?: string;
    color?: string;
    reusable?: boolean;
    ordered?: boolean;
    options?: PBQOption[];
    option_group?: string;
    input_validation?: string;
    radio_buttons?: PBQRadioButton[];
    checkboxes?: PBQCheckboxItem[];
    placement?: { type: 'diagram' | 'modal' | 'inline'; modal_id?: string; tab_id?: string };
    columns?: string[];
    rows?: Array<Record<string, string>>;
    image_src?: string;
    object_fit?: 'contain' | 'cover' | 'fill';
}

export interface BuilderModalTab {
    id: string;
    label: string;
    content?: Record<string, unknown>;
}

export type ModalMode = 'image' | 'single' | 'tabs';

export type DesignMode = 'pbq' | 'modal';

export type TabId = 'design' | 'json' | 'preview';

export interface BuilderModal {
    id: string;
    label: string;
    style: 'magnifier' | 'hotspot';
    position: { x: number; y: number };
    size: { width: number; height: number };
    dialog_size?: { width: number; height: number };
    src?: string;
    content?: Record<string, unknown>;
    tabs?: BuilderModalTab[];
}

export interface BuilderPBQ {
    id?: string;
    slug?: string;
    title: string;
    type: string;
    instructions: string;
    background_image: string;
    constraints: {
        unique_options: boolean;
        options_per_component: number;
        allow_partial_submission: boolean;
    };
    components: BuilderComponent[];
    modals: BuilderModal[];
    scoring: {
        method: string;
        per_component_correct: number;
        per_component_partial: number;
        negative_marking: boolean;
    };
    metadata: Record<string, unknown>;
}
