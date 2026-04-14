import axios from 'axios';

export interface PbqListItem {
    pbq_id: string;
    slug: string;
    title: string;
    description: string | null;
}

export const getPbqs = async (params?: { per_page?: number }): Promise<PbqListItem[]> => {
    const { data } = await axios.get<{ pbqs: PbqListItem[] }>('/api/v1/pbqs', {
        params,
    });
    return data.pbqs ?? [];
};

export const getPbqDemo = async (pbqSlug: string) => {
    const { data } = await axios.get(`/api/v1/pbqs/${pbqSlug}/demo`);
    return data;
};

export const uploadPbqBackground = async (pbqId: string, file: File): Promise<void> => {
    const formData = new FormData();
    formData.append('background', file);

    await axios.post(`/api/admin/pbqs/${pbqId}/upload-background`, formData, {
        headers: {
            'Content-Type': 'multipart/form-data',
        },
    });
};
