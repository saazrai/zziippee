<template>
    <AdminLayout pageTitle="Course Sheet Comparison">
        <div class="container mx-auto max-w-7xl px-4 py-8">
            <!-- Top Navigation & Back Link -->
            <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <Link
                        v-if="selectedCourse"
                        :href="route('admin.catalog.courses.show', selectedCourse.slug)"
                        class="mb-2 inline-flex items-center gap-1 text-sm font-medium text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300"
                    >
                        <ChevronLeft class="h-4 w-4" />
                        Back to Course Details
                    </Link>
                    <h1 class="text-3xl font-extrabold tracking-tight text-gray-900 dark:text-white">Course vs. Google Sheets Comparison</h1>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                        Real-time inspection of database records, Google Sheets curriculum tabs, and question production readiness.
                    </p>
                </div>

                <div class="flex items-center gap-2">
                    <button
                        v-if="comparisonData && !loading"
                        @click="runComparison(true)"
                        class="inline-flex items-center gap-1.5 rounded-lg border border-gray-300 bg-white px-3.5 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700"
                        title="Force refresh from Google Drive API"
                    >
                        <RefreshCw class="h-4 w-4" :class="{ 'animate-spin': loading }" />
                        <span>Refresh from Drive</span>
                    </button>
                </div>
            </div>

            <!-- Course Status Cards -->
            <div class="mb-8">
                <h2 class="mb-3 text-xs font-bold tracking-wider text-gray-500 uppercase dark:text-gray-400">
                    Select a Course to Sync ({{ courses.length }})
                </h2>
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                    <button
                        v-for="course in courses"
                        :key="course.id"
                        type="button"
                        @click="selectCourse(course)"
                        class="flex flex-col rounded-xl border p-4 text-left shadow-sm transition hover:shadow-md"
                        :class="
                            selectedCourseId === course.id
                                ? 'border-blue-500 bg-blue-50/80 ring-1 ring-blue-500/50 dark:border-blue-500 dark:bg-blue-950/30'
                                : 'border-gray-200 bg-white hover:border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:hover:border-gray-600'
                        "
                    >
                        <div class="mb-2 flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <div class="truncate text-[11px] font-semibold tracking-wider text-gray-400 uppercase dark:text-gray-500">
                                    {{ course.vendor?.name || 'Unassigned' }}
                                </div>
                                <div class="truncate text-sm font-bold text-gray-900 dark:text-white">{{ course.code || course.slug }}</div>
                            </div>
                            <CheckCircle2 v-if="selectedCourseId === course.id" class="h-4 w-4 shrink-0 text-blue-600 dark:text-blue-400" />
                        </div>
                        <div class="mb-3 line-clamp-2 text-xs text-gray-600 dark:text-gray-400">{{ course.name }}</div>
                        <div class="mt-auto grid grid-cols-3 gap-1.5 border-t border-gray-100 pt-2.5 text-center dark:border-gray-700/60">
                            <div>
                                <div class="text-sm font-extrabold text-gray-900 dark:text-white">{{ course.stats?.domains ?? 0 }}</div>
                                <div class="text-[9px] font-semibold tracking-wide text-gray-400 uppercase dark:text-gray-500">Domains</div>
                            </div>
                            <div>
                                <div class="text-sm font-extrabold text-gray-900 dark:text-white">{{ course.stats?.topics ?? 0 }}</div>
                                <div class="text-[9px] font-semibold tracking-wide text-gray-400 uppercase dark:text-gray-500">Topics</div>
                            </div>
                            <div>
                                <div class="text-sm font-extrabold text-blue-600 dark:text-blue-400">
                                    {{ course.stats?.questions_published ?? 0 }}/{{ course.stats?.questions_total ?? 0 }}
                                </div>
                                <div class="text-[9px] font-semibold tracking-wide text-gray-400 uppercase dark:text-gray-500">Ready MCQs</div>
                            </div>
                        </div>
                    </button>
                    <div
                        v-if="courses.length === 0"
                        class="col-span-full rounded-xl border border-dashed border-gray-300 p-8 text-center text-sm text-gray-500 dark:border-gray-700 dark:text-gray-400"
                    >
                        No active courses found.
                    </div>
                </div>
            </div>

            <!-- Controls Card (Selected Course & Sheet Name) -->
            <div class="mb-8 rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <form @submit.prevent="runComparison(false)" class="grid grid-cols-1 items-end gap-4 md:grid-cols-12">
                    <div class="md:col-span-5">
                        <label class="mb-1.5 block text-xs font-semibold tracking-wider text-gray-500 uppercase dark:text-gray-400">
                            Selected Course
                        </label>
                        <div
                            class="flex h-[42px] items-center truncate rounded-lg border border-gray-300 bg-gray-50 px-3.5 text-sm font-medium text-gray-900 dark:border-gray-600 dark:bg-gray-900/40 dark:text-white"
                        >
                            <span v-if="selectedCourse" class="truncate">
                                {{ selectedCourse.code ? `[${selectedCourse.code}] ` : '' }}{{ selectedCourse.name }}
                                <span v-if="selectedCourse.vendor" class="text-gray-500 dark:text-gray-400">({{ selectedCourse.vendor.name }})</span>
                            </span>
                            <span v-else class="text-gray-400 dark:text-gray-500">Select a course card above</span>
                        </div>
                    </div>

                    <div class="md:col-span-4">
                        <label class="mb-1.5 block text-xs font-semibold tracking-wider text-gray-500 uppercase dark:text-gray-400">
                            Google Sheet Name / ID
                        </label>
                        <input
                            v-model="sheetNameInput"
                            type="text"
                            placeholder="e.g. SY0-701 or CISSP (2024)"
                            class="block w-full rounded-lg border border-gray-300 bg-white px-3.5 py-2 text-sm text-gray-900 shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                        />
                    </div>

                    <div class="flex gap-2 md:col-span-3">
                        <button
                            type="submit"
                            :disabled="!selectedCourseId || loading"
                            class="inline-flex flex-1 items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition-colors duration-150 hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none disabled:cursor-not-allowed disabled:opacity-50"
                        >
                            <Loader2 v-if="loading" class="h-4 w-4 animate-spin" />
                            <Search v-else class="h-4 w-4" />
                            <span>Connect & Compare</span>
                        </button>
                    </div>
                </form>

                <div
                    v-if="comparisonData && comparisonData.sheet"
                    class="mt-3 flex items-center justify-between border-t border-gray-100 pt-3 text-xs text-gray-500 dark:border-gray-700/60 dark:text-gray-400"
                >
                    <span class="inline-flex items-center gap-1">
                        <CheckCircle2 class="h-3.5 w-3.5 text-green-500" />
                        Connected to Spreadsheet:
                        <strong class="font-mono text-gray-700 dark:text-gray-300">{{ comparisonData.sheet.sheet_name }}</strong>
                    </span>
                    <span>Last checked: {{ formatTimestamp(comparisonData.sheet.fetched_at) }}</span>
                </div>
            </div>

            <!-- Error Alert -->
            <div
                v-if="errorMessage"
                class="mb-8 flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700 shadow-sm dark:border-red-900/40 dark:bg-red-900/20 dark:text-red-300"
            >
                <AlertCircle class="mt-0.5 h-5 w-5 shrink-0 text-red-500" />
                <div>
                    <h4 class="mb-1 font-semibold">Connection / Comparison Error</h4>
                    <p>{{ errorMessage }}</p>
                </div>
            </div>

            <!-- Loading Skeleton / Spinner -->
            <div v-if="loading" class="py-16 text-center">
                <Loader2 class="mx-auto mb-4 h-12 w-12 animate-spin text-blue-500" />
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200">Inspecting Google Sheets & Database...</h3>
                <p class="mx-auto mt-1 max-w-md text-sm text-gray-500 dark:text-gray-400">
                    Querying tab row counts from Google Drive and computing real-time question production readiness statistics.
                </p>
            </div>

            <!-- Comparison Dashboard Results -->
            <div v-else-if="comparisonData">
                <!-- Action Bar: Sync Commands -->
                <div
                    class="mb-8 flex flex-col justify-between gap-4 rounded-xl bg-gradient-to-r from-blue-900 to-indigo-900 p-5 text-white shadow-md sm:flex-row sm:items-center"
                >
                    <div>
                        <h3 class="flex items-center gap-2 text-lg font-bold">
                            <Layers class="h-5 w-5 text-blue-300" />
                            <span>Direct Data Synchronization</span>
                        </h3>
                        <p class="mt-0.5 text-xs text-blue-200">
                            Sync curriculum or question items directly from <strong>{{ comparisonData.sheet?.sheet_name }}</strong> into this course.
                        </p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2.5">
                        <button
                            @click="triggerCurriculumSync"
                            class="inline-flex items-center gap-1.5 rounded-lg bg-blue-500 px-4 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-blue-600"
                        >
                            <Upload class="h-4 w-4" />
                            <span>Sync Curriculum</span>
                        </button>
                    </div>
                </div>

                <!-- KPI Comparison Grid (7 Cards) -->
                <div class="mb-8 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                    <!-- Card 1: Domains -->
                    <div
                        class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:shadow-md dark:border-gray-700 dark:bg-gray-800"
                    >
                        <div class="mb-3 flex items-center justify-between">
                            <span class="text-xs font-bold tracking-wider text-gray-500 uppercase dark:text-gray-400">Domains</span>
                            <span :class="getStatusBadgeClass(comparisonData.db.domains.count, getSheetRowCount('Domains'))">
                                {{ getStatusText(comparisonData.db.domains.count, getSheetRowCount('Domains')) }}
                            </span>
                        </div>
                        <div class="flex items-baseline justify-between">
                            <div>
                                <div class="text-2xl font-extrabold text-gray-900 dark:text-white">{{ comparisonData.db.domains.count }}</div>
                                <div class="text-xs text-gray-500 dark:text-gray-400">in Database</div>
                            </div>
                            <div class="text-right">
                                <div class="text-2xl font-extrabold text-blue-600 dark:text-blue-400">{{ getSheetRowCount('Domains') }}</div>
                                <div class="text-xs text-gray-500 dark:text-gray-400">in Google Sheet</div>
                            </div>
                        </div>
                        <div class="mt-3 flex items-center justify-end border-t border-gray-100 pt-3 dark:border-gray-700/60">
                            <button
                                @click="triggerCurriculumSync(['Domains'])"
                                class="inline-flex items-center gap-1.5 rounded-lg bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-600 shadow-sm transition hover:bg-blue-100 dark:bg-blue-900/30 dark:text-blue-400 dark:hover:bg-blue-900/50"
                            >
                                <Upload class="h-3.5 w-3.5" />
                                <span>Sync</span>
                            </button>
                        </div>
                    </div>

                    <!-- Card 2: Objectives -->
                    <div
                        class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:shadow-md dark:border-gray-700 dark:bg-gray-800"
                    >
                        <div class="mb-3 flex items-center justify-between">
                            <span class="text-xs font-bold tracking-wider text-gray-500 uppercase dark:text-gray-400">Objectives</span>
                            <span :class="getStatusBadgeClass(comparisonData.db.objectives.count, getSheetRowCount('Objectives'))">
                                {{ getStatusText(comparisonData.db.objectives.count, getSheetRowCount('Objectives')) }}
                            </span>
                        </div>
                        <div class="flex items-baseline justify-between">
                            <div>
                                <div class="text-2xl font-extrabold text-gray-900 dark:text-white">{{ comparisonData.db.objectives.count }}</div>
                                <div class="text-xs text-gray-500 dark:text-gray-400">in Database</div>
                            </div>
                            <div class="text-right">
                                <div class="text-2xl font-extrabold text-blue-600 dark:text-blue-400">{{ getSheetRowCount('Objectives') }}</div>
                                <div class="text-xs text-gray-500 dark:text-gray-400">in Google Sheet</div>
                            </div>
                        </div>
                        <div class="mt-3 flex items-center justify-end border-t border-gray-100 pt-3 dark:border-gray-700/60">
                            <button
                                @click="triggerCurriculumSync(['Objectives'])"
                                class="inline-flex items-center gap-1.5 rounded-lg bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-600 shadow-sm transition hover:bg-blue-100 dark:bg-blue-900/30 dark:text-blue-400 dark:hover:bg-blue-900/50"
                            >
                                <Upload class="h-3.5 w-3.5" />
                                <span>Sync</span>
                            </button>
                        </div>
                    </div>

                    <!-- Card 3: Lessons (when available) -->
                    <div
                        v-if="(comparisonData.db.lessons?.count || 0) > 0 || getSheetRowCount('Lessons') > 0"
                        class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:shadow-md dark:border-gray-700 dark:bg-gray-800"
                    >
                        <div class="mb-3 flex items-center justify-between">
                            <span class="text-xs font-bold tracking-wider text-gray-500 uppercase dark:text-gray-400">Lessons</span>
                            <span :class="getStatusBadgeClass(comparisonData.db.lessons.count, getSheetRowCount('Lessons'))">
                                {{ getStatusText(comparisonData.db.lessons.count, getSheetRowCount('Lessons')) }}
                            </span>
                        </div>
                        <div class="flex items-baseline justify-between">
                            <div>
                                <div class="text-2xl font-extrabold text-gray-900 dark:text-white">{{ comparisonData.db.lessons.count }}</div>
                                <div class="text-xs text-gray-500 dark:text-gray-400">in Database</div>
                            </div>
                            <div class="text-right">
                                <div class="text-2xl font-extrabold text-blue-600 dark:text-blue-400">{{ getSheetRowCount('Lessons') }}</div>
                                <div class="text-xs text-gray-500 dark:text-gray-400">in Google Sheet</div>
                            </div>
                        </div>
                        <div class="mt-3 flex items-center justify-end border-t border-gray-100 pt-3 dark:border-gray-700/60">
                            <button
                                @click="triggerCurriculumSync(['Lessons'])"
                                class="inline-flex items-center gap-1.5 rounded-lg bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-600 shadow-sm transition hover:bg-blue-100 dark:bg-blue-900/30 dark:text-blue-400 dark:hover:bg-blue-900/50"
                            >
                                <Upload class="h-3.5 w-3.5" />
                                <span>Sync</span>
                            </button>
                        </div>
                    </div>

                    <!-- Card 4: Topics -->
                    <div
                        class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:shadow-md dark:border-gray-700 dark:bg-gray-800"
                    >
                        <div class="mb-3 flex items-center justify-between">
                            <span class="text-xs font-bold tracking-wider text-gray-500 uppercase dark:text-gray-400">Topics</span>
                            <span :class="getStatusBadgeClass(comparisonData.db.topics.count, getSheetRowCount('Topics'))">
                                {{ getStatusText(comparisonData.db.topics.count, getSheetRowCount('Topics')) }}
                            </span>
                        </div>
                        <div class="flex items-baseline justify-between">
                            <div>
                                <div class="text-2xl font-extrabold text-gray-900 dark:text-white">{{ comparisonData.db.topics.count }}</div>
                                <div class="text-xs text-gray-500 dark:text-gray-400">in Database</div>
                            </div>
                            <div class="text-right">
                                <div class="text-2xl font-extrabold text-blue-600 dark:text-blue-400">{{ getSheetRowCount('Topics') }}</div>
                                <div class="text-xs text-gray-500 dark:text-gray-400">in Google Sheet</div>
                            </div>
                        </div>
                        <div class="mt-3 flex items-center justify-end border-t border-gray-100 pt-3 dark:border-gray-700/60">
                            <button
                                @click="triggerCurriculumSync(['Topics'])"
                                class="inline-flex items-center gap-1.5 rounded-lg bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-600 shadow-sm transition hover:bg-blue-100 dark:bg-blue-900/30 dark:text-blue-400 dark:hover:bg-blue-900/50"
                            >
                                <Upload class="h-3.5 w-3.5" />
                                <span>Sync</span>
                            </button>
                        </div>
                    </div>

                    <!-- Card 5: Concepts (when available) -->
                    <div
                        v-if="(comparisonData.db.concepts?.count || 0) > 0 || getSheetRowCount('Concepts') > 0"
                        class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:shadow-md dark:border-gray-700 dark:bg-gray-800"
                    >
                        <div class="mb-3 flex items-center justify-between">
                            <span class="text-xs font-bold tracking-wider text-gray-500 uppercase dark:text-gray-400">Concepts</span>
                            <span
                                :class="
                                    getStatusBadgeClass(
                                        comparisonData.db.concepts.mapped_count ?? comparisonData.db.concepts.count,
                                        getSheetRowCount('Concepts'),
                                    )
                                "
                            >
                                {{
                                    getStatusText(
                                        comparisonData.db.concepts.mapped_count ?? comparisonData.db.concepts.count,
                                        getSheetRowCount('Concepts'),
                                    )
                                }}
                            </span>
                        </div>
                        <div class="flex items-baseline justify-between">
                            <div>
                                <div class="text-2xl font-extrabold text-gray-900 dark:text-white">
                                    {{ comparisonData.db.concepts.mapped_count ?? comparisonData.db.concepts.count }}
                                </div>
                                <div class="text-xs text-gray-500 dark:text-gray-400">
                                    topic mappings in Database ({{ comparisonData.db.concepts.count }} unique concepts)
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="text-2xl font-extrabold text-blue-600 dark:text-blue-400">{{ getSheetRowCount('Concepts') }}</div>
                                <div class="text-xs text-gray-500 dark:text-gray-400">in Google Sheet</div>
                            </div>
                        </div>
                        <div class="mt-3 flex items-center justify-end border-t border-gray-100 pt-3 dark:border-gray-700/60">
                            <button
                                @click="triggerCurriculumSync(['Concepts'])"
                                class="inline-flex items-center gap-1.5 rounded-lg bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-600 shadow-sm transition hover:bg-blue-100 dark:bg-blue-900/30 dark:text-blue-400 dark:hover:bg-blue-900/50"
                            >
                                <Upload class="h-3.5 w-3.5" />
                                <span>Sync</span>
                            </button>
                        </div>
                    </div>

                    <!-- Card 6: Supporting Tasks (when available) -->
                    <div
                        v-if="(comparisonData.db.supporting_tasks?.count || 0) > 0 || getSupportingTasksSheetTab()"
                        class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:shadow-md dark:border-gray-700 dark:bg-gray-800"
                    >
                        <div class="mb-3 flex items-center justify-between">
                            <span class="text-xs font-bold tracking-wider text-gray-500 uppercase dark:text-gray-400">Supporting Tasks</span>
                            <span
                                :class="
                                    getStatusBadgeClass(comparisonData.db.supporting_tasks?.count || 0, getSupportingTasksSheetTab()?.row_count || 0)
                                "
                            >
                                {{ getStatusText(comparisonData.db.supporting_tasks?.count || 0, getSupportingTasksSheetTab()?.row_count || 0) }}
                            </span>
                        </div>
                        <div class="flex items-baseline justify-between">
                            <div>
                                <div class="text-2xl font-extrabold text-gray-900 dark:text-white">
                                    {{ comparisonData.db.supporting_tasks?.count || 0 }}
                                </div>
                                <div class="text-xs text-gray-500 dark:text-gray-400">in Database</div>
                            </div>
                            <div class="text-right">
                                <div class="text-2xl font-extrabold text-blue-600 dark:text-blue-400">
                                    {{ getSupportingTasksSheetTab()?.row_count || 0 }}
                                </div>
                                <div class="text-xs text-gray-500 dark:text-gray-400">in Google Sheet</div>
                            </div>
                        </div>
                        <div class="mt-3 flex items-center justify-end border-t border-gray-100 pt-3 dark:border-gray-700/60">
                            <button
                                @click="triggerCurriculumSync(['Supporting Tasks', 'Supporting Task', 'Tasks'])"
                                class="inline-flex items-center gap-1.5 rounded-lg bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-600 shadow-sm transition hover:bg-blue-100 dark:bg-blue-900/30 dark:text-blue-400 dark:hover:bg-blue-900/50"
                            >
                                <Upload class="h-3.5 w-3.5" />
                                <span>Sync</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Full-Width MCQ & Question Bank Command Center -->
                <div
                    class="mb-6 rounded-xl border border-amber-200 bg-gradient-to-br from-amber-50/70 via-orange-50/40 to-white p-4 shadow-sm transition sm:p-5 dark:border-amber-900/50 dark:from-gray-800 dark:via-gray-800/90 dark:to-gray-800"
                >
                    <div
                        class="flex flex-col justify-between gap-4 border-b border-amber-200/60 pb-4 lg:flex-row lg:items-center dark:border-amber-900/40"
                    >
                        <div>
                            <div class="mb-1 flex items-center gap-2">
                                <span
                                    class="inline-flex items-center justify-center rounded-lg bg-amber-500/10 p-2 text-amber-600 dark:bg-amber-400/10 dark:text-amber-400"
                                >
                                    <Brain class="h-5 w-5" />
                                </span>
                                <div>
                                    <h3 class="flex items-center gap-2 text-lg font-black text-gray-900 dark:text-white">
                                        MCQs & Question Bank Command Center
                                        <span
                                            class="rounded-full bg-amber-100 px-2 py-0.5 text-xs font-bold text-amber-800 dark:bg-amber-900/60 dark:text-amber-300"
                                        >
                                            {{ availableQuestionTabNames.length }} Sheets Detected
                                        </span>
                                    </h3>
                                    <p class="text-[11px] text-gray-600 dark:text-gray-400">
                                        Monitor production readiness, select specific Google Sheet tabs, and synchronize directly to the database.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Summary Stat Pills & Live Refresh -->
                        <div
                            class="flex flex-wrap items-center gap-3 rounded-lg border border-amber-100 bg-white/80 p-2.5 shadow-sm dark:border-amber-900/30 dark:bg-gray-900/60"
                        >
                            <div class="border-r border-gray-200 px-2.5 dark:border-gray-700">
                                <div class="text-[10px] font-bold tracking-wider text-gray-400 uppercase dark:text-gray-500">Sheet Ready</div>
                                <div class="text-lg font-black text-green-600 dark:text-green-400">{{ comparisonData.sheet?.ready_mcqs || 0 }}</div>
                            </div>
                            <div class="border-r border-gray-200 px-2.5 dark:border-gray-700">
                                <div class="text-[10px] font-bold tracking-wider text-gray-400 uppercase dark:text-gray-500">Sheet Total</div>
                                <div class="text-lg font-black text-indigo-600 dark:text-indigo-400">{{ comparisonData.sheet?.total_mcqs || 0 }}</div>
                            </div>
                            <div class="border-r border-gray-200 px-2.5 dark:border-gray-700">
                                <div class="text-[10px] font-bold tracking-wider text-gray-400 uppercase dark:text-gray-500">In Database</div>
                                <div class="text-lg font-black text-gray-800 dark:text-gray-200">{{ comparisonData.db.questions.total || 0 }}</div>
                            </div>
                            <div class="pl-0.5">
                                <button
                                    type="button"
                                    @click="refreshMcqsData"
                                    :disabled="refreshingMcqs"
                                    title="Refresh MCQs data from Google Sheets"
                                    class="inline-flex items-center gap-1 rounded-md bg-amber-100 px-2.5 py-1.5 text-xs font-bold text-amber-900 transition hover:bg-amber-200/80 focus:outline-none disabled:opacity-50 dark:bg-amber-900/50 dark:text-amber-200 dark:hover:bg-amber-900/80"
                                >
                                    <RefreshCw class="h-3 w-3" :class="{ 'animate-spin': refreshingMcqs }" />
                                    <span>{{ refreshingMcqs ? 'Refreshing...' : 'Refresh' }}</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- 3-State Production Readiness & Sync Bar -->
                    <div v-if="comparisonData.sheet" class="my-4">
                        <div class="mb-1.5 flex flex-wrap items-center justify-between gap-2 text-xs font-bold">
                            <span class="text-gray-700 dark:text-gray-300">Overall Production & Sync Status</span>
                            <div class="flex items-center gap-3 text-[11px]">
                                <span class="flex items-center gap-1 text-emerald-600 dark:text-emerald-400" title="Already Synced in Database">
                                    <span class="inline-block h-2 w-2 rounded-full bg-emerald-500"></span>
                                    <span>{{ overallMcqReadiness.syncedCount }} Synced</span>
                                </span>
                                <span class="flex items-center gap-1 text-blue-600 dark:text-blue-400" title="Ready in Sheet but pending import">
                                    <span class="inline-block h-2 w-2 rounded-full bg-blue-500"></span>
                                    <span>{{ overallMcqReadiness.readyToSyncCount }} Ready to Sync</span>
                                </span>
                                <span class="flex items-center gap-1 text-gray-500 dark:text-gray-400" title="Draft or incomplete in Sheet">
                                    <span class="inline-block h-2 w-2 rounded-full bg-gray-400"></span>
                                    <span>{{ overallMcqReadiness.notReadyCount }} Not Ready</span>
                                </span>
                            </div>
                        </div>
                        <div
                            class="flex h-2.5 w-full overflow-hidden rounded-full border border-gray-200/60 bg-gray-100 p-0.5 shadow-inner dark:border-gray-700/60 dark:bg-gray-800"
                        >
                            <div
                                v-if="overallMcqReadiness.syncedPct > 0"
                                class="h-full rounded-l-full bg-emerald-500 transition-all duration-300"
                                :style="{ width: overallMcqReadiness.syncedPct + '%' }"
                                :title="overallMcqReadiness.syncedCount + ' Already Synced (In DB)'"
                            ></div>
                            <div
                                v-if="overallMcqReadiness.readyToSyncPct > 0"
                                class="relative h-full overflow-hidden bg-blue-500 transition-all duration-300"
                                :class="{ 'rounded-l-full': overallMcqReadiness.syncedPct === 0 }"
                                :style="{ width: overallMcqReadiness.readyToSyncPct + '%' }"
                                :title="overallMcqReadiness.readyToSyncCount + ' Ready to be Synced'"
                            >
                                <div class="absolute inset-0 animate-pulse bg-white/20"></div>
                            </div>
                            <div
                                v-if="overallMcqReadiness.notReadyPct > 0"
                                class="h-full rounded-r-full bg-gray-300 transition-all duration-300 dark:bg-gray-700"
                                :style="{ width: overallMcqReadiness.notReadyPct + '%' }"
                                :title="overallMcqReadiness.notReadyCount + ' Not Ready to Sync (Drafts)'"
                            ></div>
                        </div>
                    </div>

                    <!-- Tab Selection Interface -->
                    <div class="mt-4 border-t border-amber-200/60 pt-3 dark:border-amber-900/40">
                        <div class="mb-3 flex flex-col justify-between gap-2 sm:flex-row sm:items-center">
                            <div>
                                <h4 class="flex items-center gap-1.5 text-xs font-black tracking-wider text-gray-800 uppercase dark:text-gray-200">
                                    <span>Select Specific Question Tabs to Sync</span>
                                    <span class="text-[11px] font-semibold text-gray-500 lowercase dark:text-gray-400">
                                        ({{ selectedQuestionTabs.length }} of {{ availableQuestionTabNames.length }} selected)
                                    </span>
                                </h4>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <button
                                    type="button"
                                    @click="selectAllQuestionTabs"
                                    class="rounded border border-gray-300 bg-white px-2 py-0.5 text-[11px] font-semibold text-gray-700 transition hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
                                >
                                    Select All
                                </button>
                                <button
                                    type="button"
                                    @click="deselectAllQuestionTabs"
                                    class="rounded border border-gray-300 bg-white px-2 py-0.5 text-[11px] font-semibold text-gray-700 transition hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
                                >
                                    Deselect All
                                </button>
                            </div>
                        </div>

                        <!-- Selectable Tab Tiles Grid (Exactly 4 Tabs per Row) -->
                        <div class="mb-4 grid grid-cols-1 gap-2.5 sm:grid-cols-2 md:grid-cols-4 lg:grid-cols-4 xl:grid-cols-4">
                            <div
                                v-for="tab in availableQuestionTabNames"
                                :key="tab"
                                @click="toggleQuestionTab(tab)"
                                class="relative flex cursor-pointer flex-col justify-between overflow-hidden rounded-lg border p-3 transition select-none"
                                :class="
                                    selectedQuestionTabs.includes(tab)
                                        ? 'border-blue-500 bg-blue-50/90 shadow-sm ring-1 ring-blue-500/50 dark:border-blue-500 dark:bg-blue-950/40'
                                        : 'border-gray-200 bg-white opacity-85 hover:border-gray-300 hover:opacity-100 dark:border-gray-700 dark:bg-gray-800/80 dark:hover:border-gray-600'
                                "
                            >
                                <div class="mb-1.5 flex items-start justify-between gap-2">
                                    <span class="truncate text-xs font-extrabold text-gray-900 dark:text-white" :title="tab">{{ tab }}</span>
                                    <div
                                        class="flex h-3.5 w-3.5 shrink-0 items-center justify-center rounded border transition-colors"
                                        :class="
                                            selectedQuestionTabs.includes(tab)
                                                ? 'border-blue-600 bg-blue-600 text-white'
                                                : 'border-gray-300 bg-white dark:border-gray-600 dark:bg-gray-700'
                                        "
                                    >
                                        <Check v-if="selectedQuestionTabs.includes(tab)" class="h-2.5 w-2.5 stroke-[3]" />
                                    </div>
                                </div>

                                <!-- 3-State Mini Readiness Status & Progress Bar per Tab -->
                                <div class="mb-2.5">
                                    <div class="mb-1 flex justify-between text-[9px] font-bold tracking-tight">
                                        <span class="text-emerald-600 dark:text-emerald-400" title="Already Synced in Database">
                                            ● {{ getTabReadiness(tab).syncedCount }} Synced
                                        </span>
                                        <span
                                            v-if="getTabReadiness(tab).readyToSyncCount > 0"
                                            class="text-blue-600 dark:text-blue-400"
                                            title="Ready in Sheet to Sync"
                                        >
                                            ● {{ getTabReadiness(tab).readyToSyncCount }} Ready
                                        </span>
                                        <span
                                            v-if="getTabReadiness(tab).notReadyCount > 0"
                                            class="text-gray-500 dark:text-gray-400"
                                            title="Draft / Not Ready"
                                        >
                                            ● {{ getTabReadiness(tab).notReadyCount }} Draft
                                        </span>
                                    </div>
                                    <div
                                        class="flex h-2 w-full overflow-hidden rounded-full border border-gray-200/50 bg-gray-100 p-0.5 shadow-inner dark:border-gray-700/50 dark:bg-gray-800"
                                    >
                                        <div
                                            v-if="getTabReadiness(tab).syncedPct > 0"
                                            class="h-full rounded-l-full bg-emerald-500 transition-all duration-300"
                                            :style="{ width: getTabReadiness(tab).syncedPct + '%' }"
                                            :title="getTabReadiness(tab).syncedCount + ' Already Synced'"
                                        ></div>
                                        <div
                                            v-if="getTabReadiness(tab).readyToSyncPct > 0"
                                            class="relative h-full overflow-hidden bg-blue-500 transition-all duration-300"
                                            :class="{ 'rounded-l-full': getTabReadiness(tab).syncedPct === 0 }"
                                            :style="{ width: getTabReadiness(tab).readyToSyncPct + '%' }"
                                            :title="getTabReadiness(tab).readyToSyncCount + ' Ready to Sync'"
                                        >
                                            <div class="absolute inset-0 animate-pulse bg-white/20"></div>
                                        </div>
                                        <div
                                            v-if="getTabReadiness(tab).notReadyPct > 0"
                                            class="h-full rounded-r-full bg-gray-300 transition-all duration-300 dark:bg-gray-700"
                                            :style="{ width: getTabReadiness(tab).notReadyPct + '%' }"
                                            :title="getTabReadiness(tab).notReadyCount + ' Not Ready to Sync'"
                                        ></div>
                                    </div>
                                </div>

                                <div class="mt-auto flex items-center justify-between border-t border-gray-100 pt-1.5 dark:border-gray-700/60">
                                    <span class="text-[11px] font-black text-blue-600 dark:text-blue-400">
                                        {{ comparisonData.sheet?.tabs?.[tab]?.row_count || 0 }} rows
                                    </span>
                                    <span
                                        class="rounded px-1.5 py-0.5 text-[10px] font-extrabold transition-colors"
                                        :class="
                                            (comparisonData.sheet?.tabs?.[tab]?.in_db_count || 0) >=
                                                (comparisonData.sheet?.tabs?.[tab]?.row_count || 0) &&
                                            (comparisonData.sheet?.tabs?.[tab]?.row_count || 0) > 0
                                                ? 'bg-green-100 text-green-800 dark:bg-green-900/60 dark:text-green-300'
                                                : (comparisonData.sheet?.tabs?.[tab]?.in_db_count || 0) > 0
                                                  ? 'bg-blue-100 text-blue-800 dark:bg-blue-900/60 dark:text-blue-300'
                                                  : 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-400'
                                        "
                                        :title="
                                            (comparisonData.sheet?.tabs?.[tab]?.in_db_count || 0) +
                                            ' of ' +
                                            (comparisonData.sheet?.tabs?.[tab]?.row_count || 0) +
                                            ' items currently in Database'
                                        "
                                    >
                                        {{ comparisonData.sheet?.tabs?.[tab]?.in_db_count || 0 }} in DB
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Action Button Footer -->
                        <div class="border-t border-amber-200/60 pt-3 dark:border-amber-900/40">
                            <div
                                v-if="missingCurriculumPrerequisites.length > 0"
                                class="mb-3 rounded-lg border border-red-200 bg-red-50 p-3.5 text-red-800 dark:border-red-800/60 dark:bg-red-900/30 dark:text-red-200"
                            >
                                <div class="flex items-start gap-2.5">
                                    <AlertTriangle class="mt-0.5 h-5 w-5 shrink-0 text-red-600 dark:text-red-400" />
                                    <div class="text-xs">
                                        <div class="mb-1 text-sm font-black">Prerequisite Curriculum Import Required</div>
                                        <p class="mb-2 leading-relaxed">
                                            MCQs cannot be synchronized until the curriculum hierarchy is imported first. The following curriculum
                                            sheets have pending items that are not yet in the database:
                                        </p>
                                        <div class="mb-2 flex flex-wrap gap-1.5">
                                            <span
                                                v-for="item in missingCurriculumPrerequisites"
                                                :key="item"
                                                class="inline-flex items-center rounded bg-red-100 px-2 py-0.5 font-bold text-red-900 dark:bg-red-900/80 dark:text-red-200"
                                            >
                                                ● {{ item }}
                                            </span>
                                        </div>
                                        <p class="text-[11px] font-semibold opacity-90">
                                            Please sync the above curriculum sections using the "Sync Section" or "Force Sync Section" button in the
                                            tables below before importing MCQs.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center justify-end">
                                <button
                                    @click="triggerQuestionsSync"
                                    :disabled="selectedQuestionTabs.length === 0 || missingCurriculumPrerequisites.length > 0"
                                    class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-blue-600 px-5 py-2 text-xs font-extrabold text-white shadow-sm transition hover:bg-blue-700 hover:shadow disabled:cursor-not-allowed disabled:opacity-50 disabled:shadow-none disabled:hover:bg-blue-600"
                                    :title="missingCurriculumPrerequisites.length > 0 ? 'Please import prerequisite curriculum sections first' : ''"
                                >
                                    <Shapes class="h-3.5 w-3.5" />
                                    <span v-if="missingCurriculumPrerequisites.length > 0">Prerequisites Required First</span>
                                    <span v-else-if="selectedQuestionTabs.length > 0">
                                        Sync Selected ({{ selectedQuestionTabs.length }} {{ selectedQuestionTabs.length === 1 ? 'Tab' : 'Tabs' }} ·
                                        {{ getSelectedMcqTotal }} MCQs)
                                    </span>
                                    <span v-else>Select tabs to sync</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Detailed Deep-Dive Section (Tabs) -->
                <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
                    <!-- Tab Navigation -->
                    <div class="flex flex-wrap gap-2 border-b border-gray-200 bg-gray-50 px-6 pt-4 dark:border-gray-700 dark:bg-gray-800/80">
                        <button
                            v-for="tab in availableTabs"
                            :key="tab"
                            @click="activeTab = tab"
                            class="flex items-center gap-2 rounded-t-lg border-b-2 px-4 py-2.5 text-sm font-semibold capitalize transition-colors duration-150"
                            :class="
                                activeTab === tab
                                    ? 'border-blue-600 bg-white text-blue-600 shadow-sm dark:border-blue-400 dark:bg-gray-800 dark:text-blue-400'
                                    : 'border-transparent text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-gray-200'
                            "
                        >
                            <Brain v-if="tab === 'questions'" class="h-4 w-4" />
                            <Layers v-else-if="tab === 'domains'" class="h-4 w-4" />
                            <ListChecks v-else-if="tab === 'objectives'" class="h-4 w-4" />
                            <BookOpen v-else-if="tab === 'lessons'" class="h-4 w-4" />
                            <FileText v-else-if="tab === 'topics'" class="h-4 w-4" />
                            <Lightbulb v-else-if="tab === 'concepts'" class="h-4 w-4" />
                            <CheckSquare v-else-if="tab === 'supporting_tasks'" class="h-4 w-4" />
                            <span>{{ tab === 'questions' ? 'Questions & Readiness' : tab === 'supporting_tasks' ? 'Supporting Tasks' : tab }}</span>
                            <span
                                class="ml-1 rounded-full bg-gray-200 px-2 py-0.5 text-[10px] font-bold text-gray-700 dark:bg-gray-700 dark:text-gray-300"
                            >
                                {{ getTabBadgeCount(tab) }}
                            </span>
                        </button>
                    </div>

                    <!-- Tab Content 1: Questions & Readiness -->
                    <div v-if="activeTab === 'questions'" class="space-y-8 p-6">
                        <!-- Section A: Production Readiness by Domain -->
                        <div>
                            <h4 class="mb-1 flex items-center gap-2 text-base font-bold text-gray-900 dark:text-white">
                                <CheckCircle class="h-5 w-5 text-green-500" />
                                <span>Production Readiness Breakdown by Domain</span>
                            </h4>
                            <p class="mb-4 text-xs text-gray-500 dark:text-gray-400">
                                Shows exact count of published (production-ready) vs. draft questions mapped across each curriculum domain.
                            </p>
                            <div class="overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-700">
                                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                    <thead class="bg-gray-50 dark:bg-gray-900/50">
                                        <tr>
                                            <th
                                                scope="col"
                                                class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase dark:text-gray-400"
                                            >
                                                Domain #
                                            </th>
                                            <th
                                                scope="col"
                                                class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase dark:text-gray-400"
                                            >
                                                Domain Name
                                            </th>
                                            <th
                                                scope="col"
                                                class="px-4 py-3 text-right text-xs font-semibold text-gray-500 uppercase dark:text-gray-400"
                                            >
                                                Total DB MCQs
                                            </th>
                                            <th
                                                scope="col"
                                                class="px-4 py-3 text-right text-xs font-semibold text-green-600 uppercase dark:text-green-400"
                                            >
                                                Published (Ready)
                                            </th>
                                            <th
                                                scope="col"
                                                class="px-4 py-3 text-right text-xs font-semibold text-amber-600 uppercase dark:text-amber-400"
                                            >
                                                Draft (Needs Review)
                                            </th>
                                            <th
                                                scope="col"
                                                class="w-48 px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase dark:text-gray-400"
                                            >
                                                Readiness Progress
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                                        <tr
                                            v-for="dom in comparisonData.db.questions.by_domain"
                                            :key="dom.domain_id"
                                            class="hover:bg-gray-50/60 dark:hover:bg-gray-700/40"
                                        >
                                            <td class="px-4 py-3 text-sm font-bold text-gray-900 dark:text-white">{{ dom.domain_number }}</td>
                                            <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200">{{ dom.domain_name }}</td>
                                            <td class="px-4 py-3 text-right text-sm font-bold text-gray-900 dark:text-white">{{ dom.total }}</td>
                                            <td class="px-4 py-3 text-right text-sm font-semibold text-green-600 dark:text-green-400">
                                                {{ dom.published }}
                                            </td>
                                            <td class="px-4 py-3 text-right text-sm font-semibold text-amber-600 dark:text-amber-400">
                                                {{ dom.draft }}
                                            </td>
                                            <td class="px-4 py-3">
                                                <div class="flex items-center gap-2">
                                                    <div class="h-2 flex-1 overflow-hidden rounded-full bg-gray-200 dark:bg-gray-700">
                                                        <div
                                                            class="h-full bg-green-500 transition-all duration-300"
                                                            :style="{ width: getReadyPercentage(dom.published, dom.total) + '%' }"
                                                        ></div>
                                                    </div>
                                                    <span class="w-9 text-right text-xs font-bold text-gray-700 dark:text-gray-300"
                                                        >{{ getReadyPercentage(dom.published, dom.total) }}%</span
                                                    >
                                                </div>
                                            </td>
                                        </tr>
                                        <tr v-if="comparisonData.db.questions.by_domain.length === 0">
                                            <td colspan="6" class="px-4 py-6 text-center text-sm text-gray-500 dark:text-gray-400">
                                                No domain question mappings found in database for this course.
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Section B: Sheet Question Tabs Breakdown -->
                        <div>
                            <h4 class="mb-1 flex items-center gap-2 text-base font-bold text-gray-900 dark:text-white">
                                <FileText class="h-5 w-5 text-blue-500" />
                                <span>Google Sheets Question Tabs Detected</span>
                            </h4>
                            <p class="mb-4 text-xs text-gray-500 dark:text-gray-400">
                                Itemization of row counts across all MCQ / Domain question tabs present in spreadsheet
                                <strong>{{ comparisonData.sheet?.sheet_name }}</strong
                                >.
                            </p>
                            <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6">
                                <div
                                    v-for="(info, tabName) in getQuestionTabs(comparisonData.sheet?.tabs)"
                                    :key="tabName"
                                    class="rounded-lg border border-gray-200 bg-gray-50 p-3 text-center dark:border-gray-700 dark:bg-gray-900/50"
                                >
                                    <div class="mb-1 text-xs font-bold tracking-wider text-gray-500 uppercase dark:text-gray-400">{{ tabName }}</div>
                                    <div class="text-xl font-extrabold text-blue-600 dark:text-blue-400">{{ info.row_count }}</div>
                                    <div class="text-[10px] text-gray-400">rows</div>
                                </div>
                                <div
                                    v-if="Object.keys(getQuestionTabs(comparisonData.sheet?.tabs)).length === 0"
                                    class="col-span-full rounded-lg border py-4 text-center text-sm text-gray-500 dark:text-gray-400"
                                >
                                    No question tabs (MCQs, Questions, D1..D10) found in spreadsheet.
                                </div>
                            </div>
                        </div>

                        <!-- Section C: Difficulty & Bloom Level Distributions -->
                        <div class="grid grid-cols-1 gap-6 pt-2 md:grid-cols-2">
                            <div class="rounded-lg border border-gray-200 p-4 dark:border-gray-700">
                                <h5 class="mb-3 text-sm font-bold text-gray-900 dark:text-white">Database Difficulty Level Distribution</h5>
                                <div class="flex flex-wrap gap-2">
                                    <span
                                        v-for="(count, diffId) in comparisonData.db.questions.by_difficulty"
                                        :key="diffId"
                                        class="inline-flex items-center gap-1.5 rounded-full border border-blue-200 bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700 dark:border-blue-800 dark:bg-blue-900/30 dark:text-blue-300"
                                    >
                                        <span>Level {{ diffId }}:</span>
                                        <strong class="font-bold">{{ count }}</strong>
                                    </span>
                                    <span v-if="Object.keys(comparisonData.db.questions.by_difficulty).length === 0" class="text-xs text-gray-500"
                                        >No data</span
                                    >
                                </div>
                            </div>

                            <div class="rounded-lg border border-gray-200 p-4 dark:border-gray-700">
                                <h5 class="mb-3 text-sm font-bold text-gray-900 dark:text-white">Database Bloom Taxonomy Distribution</h5>
                                <div class="flex flex-wrap gap-2">
                                    <span
                                        v-for="(count, bloomId) in comparisonData.db.questions.by_bloom"
                                        :key="bloomId"
                                        class="inline-flex items-center gap-1.5 rounded-full border border-purple-200 bg-purple-50 px-3 py-1 text-xs font-semibold text-purple-700 dark:border-purple-800 dark:bg-purple-900/30 dark:text-purple-300"
                                    >
                                        <span>Bloom ID {{ bloomId }}:</span>
                                        <strong class="font-bold">{{ count }}</strong>
                                    </span>
                                    <span v-if="Object.keys(comparisonData.db.questions.by_bloom).length === 0" class="text-xs text-gray-500"
                                        >No data</span
                                    >
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tab Content 2: Domains -->
                    <div v-else-if="activeTab === 'domains'" class="p-6">
                        <h4 class="mb-4 text-base font-bold text-gray-900 dark:text-white">Domains Comparison Table</h4>
                        <div class="overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-700">
                            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                <thead class="bg-gray-50 dark:bg-gray-900/50">
                                    <tr>
                                        <th scope="col" class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase dark:text-gray-400">
                                            #
                                        </th>
                                        <th scope="col" class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase dark:text-gray-400">
                                            Database Name
                                        </th>
                                        <th scope="col" class="px-4 py-3 text-right text-xs font-semibold text-gray-500 uppercase dark:text-gray-400">
                                            DB Weight %
                                        </th>
                                        <th scope="col" class="px-4 py-3 text-left text-xs font-semibold text-blue-600 uppercase dark:text-blue-400">
                                            Sheet Domain Name (Row Comparison)
                                        </th>
                                        <th scope="col" class="px-4 py-3 text-right text-xs font-semibold text-blue-600 uppercase dark:text-blue-400">
                                            Sheet Weight %
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                                    <tr
                                        v-for="(dom, index) in comparisonData.db.domains.items"
                                        :key="dom.id"
                                        class="hover:bg-gray-50/60 dark:hover:bg-gray-700/40"
                                    >
                                        <td class="px-4 py-3 text-sm font-bold text-gray-900 dark:text-white">{{ dom.number }}</td>
                                        <td class="px-4 py-3 text-sm font-medium text-gray-900 dark:text-white">{{ dom.name }}</td>
                                        <td class="px-4 py-3 text-right text-sm font-semibold text-gray-700 dark:text-gray-300">
                                            {{ dom.weight_percentage }}%
                                        </td>
                                        <td class="px-4 py-3 text-sm text-blue-600 dark:text-blue-400">
                                            {{ getSheetCell('Domains', index, 1) || '—' }}
                                        </td>
                                        <td class="px-4 py-3 text-right text-sm font-semibold text-blue-600 dark:text-blue-400">
                                            {{ getSheetCell('Domains', index, 2) ? `${getSheetCell('Domains', index, 2)}%` : '—' }}
                                        </td>
                                    </tr>
                                    <tr v-if="comparisonData.db.domains.items.length === 0">
                                        <td colspan="5" class="px-4 py-6 text-center text-sm text-gray-500 dark:text-gray-400">
                                            No domains in database for this course. Click "Sync Curriculum" above to import from Sheet.
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Tab Content 3: Objectives -->
                    <div v-else-if="activeTab === 'objectives'" class="p-6">
                        <h4 class="mb-4 text-base font-bold text-gray-900 dark:text-white">Objectives Comparison Table</h4>
                        <div class="overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-700">
                            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                <thead class="bg-gray-50 dark:bg-gray-900/50">
                                    <tr>
                                        <th scope="col" class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase dark:text-gray-400">
                                            Code
                                        </th>
                                        <th scope="col" class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase dark:text-gray-400">
                                            Domain
                                        </th>
                                        <th scope="col" class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase dark:text-gray-400">
                                            Database Name
                                        </th>
                                        <th scope="col" class="px-4 py-3 text-left text-xs font-semibold text-blue-600 uppercase dark:text-blue-400">
                                            Sheet Objective Name (Row Comparison)
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                                    <tr
                                        v-for="(obj, index) in comparisonData.db.objectives.items"
                                        :key="obj.id"
                                        class="hover:bg-gray-50/60 dark:hover:bg-gray-700/40"
                                    >
                                        <td class="px-4 py-3 text-sm font-bold text-gray-900 dark:text-white">
                                            {{ obj.code || `${obj.domain?.number || ''}.${obj.number}` }}
                                        </td>
                                        <td class="px-4 py-3 text-xs font-medium text-gray-500 dark:text-gray-400">
                                            {{ obj.domain ? `Domain ${obj.domain.number}` : '—' }}
                                        </td>
                                        <td class="px-4 py-3 text-sm font-medium text-gray-900 dark:text-white">{{ obj.name }}</td>
                                        <td class="px-4 py-3 text-sm text-blue-600 dark:text-blue-400">
                                            {{ getSheetCell('Objectives', index, 2) || getSheetCell('Objectives', index, 1) || '—' }}
                                        </td>
                                    </tr>
                                    <tr v-if="comparisonData.db.objectives.items.length === 0">
                                        <td colspan="4" class="px-4 py-6 text-center text-sm text-gray-500 dark:text-gray-400">
                                            No objectives in database.
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Tab Content 4: Topics -->
                    <div v-else-if="activeTab === 'topics'" class="p-6">
                        <h4 class="mb-4 text-base font-bold text-gray-900 dark:text-white">
                            Topics List in Database ({{ comparisonData.db.topics.count }})
                        </h4>
                        <div class="max-h-96 overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-700">
                            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                <thead class="sticky top-0 bg-gray-50 dark:bg-gray-900/50">
                                    <tr>
                                        <th scope="col" class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase dark:text-gray-400">
                                            Code
                                        </th>
                                        <th scope="col" class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase dark:text-gray-400">
                                            Name
                                        </th>
                                        <th scope="col" class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase dark:text-gray-400">
                                            Parent Lesson
                                        </th>
                                        <th scope="col" class="px-4 py-3 text-right text-xs font-semibold text-gray-500 uppercase dark:text-gray-400">
                                            Order
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                                    <tr
                                        v-for="top in comparisonData.db.topics.items"
                                        :key="top.id"
                                        class="hover:bg-gray-50/60 dark:hover:bg-gray-700/40"
                                    >
                                        <td class="px-4 py-2.5 text-sm font-bold text-gray-900 dark:text-white">{{ top.code || top.number }}</td>
                                        <td class="px-4 py-2.5 text-sm font-medium text-gray-900 dark:text-white">{{ top.name }}</td>
                                        <td class="px-4 py-2.5 text-xs text-gray-500 dark:text-gray-400">
                                            {{ top.lesson ? `Lesson ${top.lesson.number}: ${top.lesson.name}` : '—' }}
                                        </td>
                                        <td class="px-4 py-2.5 text-right text-sm text-gray-500 dark:text-gray-400">{{ top.order }}</td>
                                    </tr>
                                    <tr v-if="comparisonData.db.topics.items.length === 0">
                                        <td colspan="4" class="px-4 py-6 text-center text-sm text-gray-500 dark:text-gray-400">
                                            No topics in database.
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Tab Content 5: Lessons -->
                    <div v-else-if="activeTab === 'lessons'" class="space-y-8 p-6">
                        <div>
                            <h4 class="mb-4 text-base font-bold text-gray-900 dark:text-white">
                                Lessons in Database ({{ comparisonData.db.lessons?.count || 0 }})
                            </h4>
                            <div class="max-h-96 overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-700">
                                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                    <thead class="sticky top-0 bg-gray-50 dark:bg-gray-900/50">
                                        <tr>
                                            <th
                                                scope="col"
                                                class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase dark:text-gray-400"
                                            >
                                                Number
                                            </th>
                                            <th
                                                scope="col"
                                                class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase dark:text-gray-400"
                                            >
                                                Code
                                            </th>
                                            <th
                                                scope="col"
                                                class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase dark:text-gray-400"
                                            >
                                                Name
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                                        <tr
                                            v-for="les in comparisonData.db.lessons?.items || []"
                                            :key="les.id"
                                            class="hover:bg-gray-50/60 dark:hover:bg-gray-700/40"
                                        >
                                            <td class="px-4 py-2.5 text-sm font-bold text-gray-900 dark:text-white">{{ les.number }}</td>
                                            <td class="px-4 py-2.5 text-sm font-medium text-gray-900 dark:text-white">{{ les.code || '—' }}</td>
                                            <td class="px-4 py-2.5 text-sm text-gray-700 dark:text-gray-300">{{ les.name }}</td>
                                        </tr>
                                        <tr v-if="!comparisonData.db.lessons?.items || comparisonData.db.lessons.items.length === 0">
                                            <td colspan="3" class="px-4 py-6 text-center text-sm text-gray-500 dark:text-gray-400">
                                                No lessons in database.
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <!-- Google Sheet Preview for Lessons -->
                        <div v-if="comparisonData.sheet?.tabs?.Lessons?.rows?.length > 0">
                            <h4 class="mb-4 text-base font-bold text-blue-600 dark:text-blue-400">
                                Google Sheet Preview: Lessons ({{ comparisonData.sheet.tabs.Lessons.row_count }} rows)
                            </h4>
                            <div class="max-h-80 overflow-x-auto rounded-lg border border-blue-100 dark:border-blue-900/30">
                                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                    <thead class="sticky top-0 bg-blue-50/50 dark:bg-blue-950/20">
                                        <tr>
                                            <th
                                                v-for="(col, i) in comparisonData.sheet.tabs.Lessons.header"
                                                :key="i"
                                                class="px-4 py-3 text-left text-xs font-semibold text-blue-800 uppercase dark:text-blue-300"
                                            >
                                                {{ col || `Col ${i + 1}` }}
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                                        <tr
                                            v-for="(row, ri) in comparisonData.sheet.tabs.Lessons.rows"
                                            :key="ri"
                                            class="hover:bg-blue-50/30 dark:hover:bg-gray-700/40"
                                        >
                                            <td v-for="(cell, ci) in row" :key="ci" class="px-4 py-2 text-xs text-gray-700 dark:text-gray-300">
                                                {{ cell }}
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Tab Content 6: Concepts -->
                    <div v-else-if="activeTab === 'concepts'" class="space-y-8 p-6">
                        <div>
                            <h4 class="mb-4 text-base font-bold text-gray-900 dark:text-white">
                                Concepts in Database ({{ comparisonData.db.concepts?.count || 0 }})
                            </h4>
                            <div class="max-h-96 overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-700">
                                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                    <thead class="sticky top-0 bg-gray-50 dark:bg-gray-900/50">
                                        <tr>
                                            <th
                                                scope="col"
                                                class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase dark:text-gray-400"
                                            >
                                                Name
                                            </th>
                                            <th
                                                scope="col"
                                                class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase dark:text-gray-400"
                                            >
                                                Canonical Concept
                                            </th>
                                            <th
                                                scope="col"
                                                class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase dark:text-gray-400"
                                            >
                                                Linked Topics
                                            </th>
                                            <th
                                                scope="col"
                                                class="px-4 py-3 text-right text-xs font-semibold text-gray-500 uppercase dark:text-gray-400"
                                            >
                                                Status
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                                        <tr
                                            v-for="con in comparisonData.db.concepts?.items || []"
                                            :key="con.id"
                                            class="hover:bg-gray-50/60 dark:hover:bg-gray-700/40"
                                        >
                                            <td class="px-4 py-2.5 text-sm font-bold text-gray-900 dark:text-white">{{ con.name }}</td>
                                            <td class="px-4 py-2.5 text-sm text-gray-600 dark:text-gray-300">{{ con.canonical_concept || '—' }}</td>
                                            <td class="px-4 py-2.5 text-xs text-gray-500 dark:text-gray-400">
                                                <span
                                                    v-for="t in con.topics || []"
                                                    :key="t.id"
                                                    class="mr-1 mb-1 inline-block rounded bg-gray-100 px-1.5 py-0.5 dark:bg-gray-700"
                                                >
                                                    {{ t.code || t.name }}
                                                </span>
                                                <span v-if="!con.topics || con.topics.length === 0">—</span>
                                            </td>
                                            <td class="px-4 py-2.5 text-right text-sm">
                                                <span :class="con.is_active ? 'text-green-600 dark:text-green-400' : 'text-gray-400'">{{
                                                    con.is_active ? 'Active' : 'Inactive'
                                                }}</span>
                                            </td>
                                        </tr>
                                        <tr v-if="!comparisonData.db.concepts?.items || comparisonData.db.concepts.items.length === 0">
                                            <td colspan="4" class="px-4 py-6 text-center text-sm text-gray-500 dark:text-gray-400">
                                                No concepts in database.
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <!-- Google Sheet Preview for Concepts -->
                        <div v-if="comparisonData.sheet?.tabs?.Concepts?.rows?.length > 0">
                            <h4 class="mb-4 text-base font-bold text-blue-600 dark:text-blue-400">
                                Google Sheet Preview: Concepts ({{ comparisonData.sheet.tabs.Concepts.row_count }} rows)
                            </h4>
                            <div class="max-h-80 overflow-x-auto rounded-lg border border-blue-100 dark:border-blue-900/30">
                                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                    <thead class="sticky top-0 bg-blue-50/50 dark:bg-blue-950/20">
                                        <tr>
                                            <th
                                                v-for="(col, i) in comparisonData.sheet.tabs.Concepts.header"
                                                :key="i"
                                                class="px-4 py-3 text-left text-xs font-semibold text-blue-800 uppercase dark:text-blue-300"
                                            >
                                                {{ col || `Col ${i + 1}` }}
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                                        <tr
                                            v-for="(row, ri) in comparisonData.sheet.tabs.Concepts.rows"
                                            :key="ri"
                                            class="hover:bg-blue-50/30 dark:hover:bg-gray-700/40"
                                        >
                                            <td v-for="(cell, ci) in row" :key="ci" class="px-4 py-2 text-xs text-gray-700 dark:text-gray-300">
                                                {{ cell }}
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Tab Content 7: Supporting Tasks -->
                    <div v-else-if="activeTab === 'supporting_tasks'" class="space-y-8 p-6">
                        <div>
                            <h4 class="mb-4 text-base font-bold text-gray-900 dark:text-white">
                                Supporting Tasks in Database ({{ comparisonData.db.supporting_tasks?.count || 0 }})
                            </h4>
                            <div class="max-h-96 overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-700">
                                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                    <thead class="sticky top-0 bg-gray-50 dark:bg-gray-900/50">
                                        <tr>
                                            <th
                                                scope="col"
                                                class="w-24 px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase dark:text-gray-400"
                                            >
                                                Number
                                            </th>
                                            <th
                                                scope="col"
                                                class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase dark:text-gray-400"
                                            >
                                                Task Statement / Description
                                            </th>
                                            <th
                                                scope="col"
                                                class="w-24 px-4 py-3 text-right text-xs font-semibold text-gray-500 uppercase dark:text-gray-400"
                                            >
                                                Status
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                                        <tr
                                            v-for="task in comparisonData.db.supporting_tasks?.items || []"
                                            :key="task.id"
                                            class="hover:bg-gray-50/60 dark:hover:bg-gray-700/40"
                                        >
                                            <td class="px-4 py-2.5 text-sm font-bold text-gray-900 dark:text-white">{{ task.number }}</td>
                                            <td class="px-4 py-2.5 text-sm font-medium text-gray-800 dark:text-gray-200">{{ task.description }}</td>
                                            <td class="px-4 py-2.5 text-right text-sm">
                                                <span :class="task.is_active ? 'text-green-600 dark:text-green-400' : 'text-gray-400'">{{
                                                    task.is_active ? 'Active' : 'Inactive'
                                                }}</span>
                                            </td>
                                        </tr>
                                        <tr
                                            v-if="!comparisonData.db.supporting_tasks?.items || comparisonData.db.supporting_tasks.items.length === 0"
                                        >
                                            <td colspan="3" class="px-4 py-6 text-center text-sm text-gray-500 dark:text-gray-400">
                                                No supporting tasks in database.
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <!-- Google Sheet Preview for Supporting Tasks -->
                        <div v-if="getSupportingTasksSheetTab()">
                            <h4 class="mb-4 text-base font-bold text-blue-600 dark:text-blue-400">
                                Google Sheet Preview: {{ getSupportingTasksSheetTab().name }} ({{ getSupportingTasksSheetTab().row_count }} rows)
                            </h4>
                            <div class="max-h-80 overflow-x-auto rounded-lg border border-blue-100 dark:border-blue-900/30">
                                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                    <thead class="sticky top-0 bg-blue-50/50 dark:bg-blue-950/20">
                                        <tr>
                                            <th
                                                v-for="(col, i) in getSupportingTasksSheetTab().header"
                                                :key="i"
                                                class="px-4 py-3 text-left text-xs font-semibold text-blue-800 uppercase dark:text-blue-300"
                                            >
                                                {{ col || `Col ${i + 1}` }}
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                                        <tr
                                            v-for="(row, ri) in getSupportingTasksSheetTab().rows"
                                            :key="ri"
                                            class="hover:bg-blue-50/30 dark:hover:bg-gray-700/40"
                                        >
                                            <td v-for="(cell, ci) in row" :key="ci" class="px-4 py-2 text-xs text-gray-700 dark:text-gray-300">
                                                {{ cell }}
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SSE Real-Time Sync Overlay Modal -->
            <Transition
                enter-active-class="transition ease-out duration-200"
                enter-from-class="opacity-0"
                enter-to-class="opacity-100"
                leave-active-class="transition ease-in duration-150"
                leave-from-class="opacity-100"
                leave-to-class="opacity-0"
            >
                <div v-if="showSyncModal" class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/60 p-4 backdrop-blur-sm">
                    <div class="w-full max-w-xl rounded-xl border bg-white p-8 text-center shadow-2xl dark:border-gray-700 dark:bg-gray-800">
                        <Loader2
                            v-if="syncStatus === 'queued' || syncStatus === 'processing'"
                            class="mx-auto mb-5 h-14 w-14 animate-spin text-blue-500"
                        />
                        <XCircle v-else-if="syncStatus === 'failed' || syncStatus === 'timed_out'" class="mx-auto mb-5 h-14 w-14 text-red-500" />
                        <AlertCircle v-else-if="syncStatus === 'done' && syncErrors.length > 0" class="mx-auto mb-5 h-14 w-14 text-yellow-500" />
                        <CheckCheck v-else-if="isAllSkipped" class="mx-auto mb-5 h-14 w-14 text-blue-500" />
                        <CheckCircle v-else-if="syncStatus === 'done'" class="mx-auto mb-5 h-14 w-14 text-green-500" />

                        <h3 class="mb-2 text-xl font-bold text-gray-900 dark:text-white">{{ syncModalTitle }}</h3>
                        <p class="mb-4 text-xs font-medium text-gray-500 dark:text-gray-400">
                            {{ syncType === 'curriculum' ? 'Curriculum Hierarchy Sync' : 'MCQs & Questions Sync' }}
                        </p>

                        <div v-if="syncStatus === 'queued' || syncStatus === 'processing'" class="mb-6">
                            <div class="mb-2.5 h-3 w-full overflow-hidden rounded-full bg-gray-200 shadow-inner dark:bg-gray-700">
                                <div
                                    class="h-full rounded-full bg-gradient-to-r from-blue-500 via-indigo-500 to-purple-600 shadow-sm transition-all duration-700 ease-out"
                                    :style="{ width: `${syncProgress}%` }"
                                ></div>
                            </div>
                            <div
                                class="flex flex-col justify-between gap-1.5 text-xs font-semibold text-gray-700 sm:flex-row sm:items-center dark:text-gray-300"
                            >
                                <span class="truncate pr-2 text-left">{{ syncMessage }}</span>
                                <span
                                    class="flex-shrink-0 rounded-md bg-gray-100 px-2 py-0.5 font-mono text-gray-500 dark:bg-gray-700/60 dark:text-gray-400"
                                    >{{ Math.round(syncProgress) }}%</span
                                >
                            </div>
                        </div>

                        <div
                            v-if="syncStatus === 'done' && syncSummary"
                            class="mb-6 rounded-xl border border-gray-200 bg-gray-50/80 p-4 text-left shadow-sm dark:border-gray-700 dark:bg-gray-900/60"
                        >
                            <div class="mb-3 flex items-center justify-between border-b border-gray-200/60 pb-2 dark:border-gray-700/60">
                                <span class="flex items-center gap-1.5 text-xs font-bold tracking-wider text-gray-700 uppercase dark:text-gray-200">
                                    <CheckCircle2 class="h-4 w-4 text-green-500" />
                                    <span>Post-Sync Summary Results</span>
                                </span>
                                <span class="text-[11px] font-semibold text-gray-500 dark:text-gray-400">
                                    {{ syncSummary.processed || syncSummary.total || 0 }} Rows Processed
                                </span>
                            </div>
                            <div class="grid grid-cols-3 gap-3 text-center">
                                <div class="rounded-lg border border-green-200/60 bg-green-50 p-2.5 dark:border-green-800/40 dark:bg-green-950/30">
                                    <div class="text-lg font-extrabold text-green-700 dark:text-green-400">{{ syncSummary.created || 0 }}</div>
                                    <div class="text-[11px] font-medium text-green-800 dark:text-green-300">New Created</div>
                                </div>
                                <div class="rounded-lg border border-blue-200/60 bg-blue-50 p-2.5 dark:border-blue-800/40 dark:bg-blue-950/30">
                                    <div class="text-lg font-extrabold text-blue-700 dark:text-blue-400">{{ syncSummary.updated || 0 }}</div>
                                    <div class="text-[11px] font-medium text-blue-800 dark:text-blue-300">Updated</div>
                                </div>
                                <div
                                    class="rounded-lg border p-2.5"
                                    :class="
                                        (syncSummary.errors || 0) > 0
                                            ? 'border-red-200/60 bg-red-50 text-red-700 dark:border-red-800/40 dark:bg-red-950/30 dark:text-red-400'
                                            : isAllSkipped
                                              ? 'border-indigo-200/60 bg-indigo-50 text-indigo-700 dark:border-indigo-800/40 dark:bg-indigo-950/30 dark:text-indigo-400'
                                              : 'border-amber-200/60 bg-amber-50 text-amber-700 dark:border-amber-800/40 dark:bg-amber-950/30 dark:text-amber-400'
                                    "
                                >
                                    <div class="text-lg font-extrabold">{{ (syncSummary.errors || 0) + (syncSummary.skipped || 0) }}</div>
                                    <div class="text-[11px] font-medium" :class="isAllSkipped ? 'text-indigo-800 dark:text-indigo-300' : ''">
                                        {{ (syncSummary.errors || 0) > 0 ? 'Errors Encountered' : 'Skipped / Unchanged' }}
                                    </div>
                                </div>
                            </div>
                            <div
                                v-if="isAllSkipped"
                                class="mt-3 flex items-center gap-2 rounded-lg border border-blue-200/60 bg-blue-100/60 p-2.5 text-xs font-medium text-blue-800 dark:border-blue-800/40 dark:bg-blue-900/30 dark:text-blue-200"
                            >
                                <CheckCheck class="h-4 w-4 shrink-0 text-blue-600 dark:text-blue-400" />
                                <span
                                    >All inspected items already exist in your database with identical content. Zero duplicate records were
                                    created.</span
                                >
                            </div>
                        </div>

                        <div
                            v-if="syncLogs.length > 0"
                            class="mb-6 max-h-48 overflow-y-auto rounded-lg border border-gray-200 bg-gray-50 p-3 text-left dark:border-gray-700 dark:bg-gray-900/50"
                        >
                            <p class="mb-1.5 text-[11px] font-bold tracking-wider text-gray-400 uppercase">Activity Log</p>
                            <ul class="space-y-1 font-mono text-xs text-gray-700 dark:text-gray-300">
                                <li v-for="(log, idx) in syncLogs" :key="idx">{{ log }}</li>
                            </ul>
                        </div>

                        <div v-if="syncErrors.length > 0" class="mb-6 max-h-32 overflow-y-auto rounded-lg bg-red-50 p-3 text-left dark:bg-red-900/20">
                            <p class="mb-1 text-xs font-bold text-red-800 dark:text-red-300">Errors Encountered:</p>
                            <ul class="list-inside list-disc text-xs text-red-700 dark:text-red-300">
                                <li v-for="(err, idx) in syncErrors" :key="idx">{{ err }}</li>
                            </ul>
                        </div>

                        <div class="flex justify-center gap-3">
                            <button
                                v-if="syncStatus === 'failed' || syncStatus === 'timed_out'"
                                type="button"
                                @click="retryLastSync"
                                class="rounded-lg bg-red-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-red-500"
                            >
                                Retry Sync
                            </button>
                            <button
                                type="button"
                                @click="closeSyncModal"
                                class="rounded-lg bg-gray-900 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-gray-800 dark:bg-gray-700 dark:hover:bg-gray-600"
                            >
                                {{
                                    syncStatus === 'done'
                                        ? 'Done'
                                        : syncStatus === 'failed' || syncStatus === 'timed_out'
                                          ? 'Close & Review'
                                          : 'Dismiss'
                                }}
                            </button>
                        </div>
                    </div>
                </div>
            </Transition>
        </div>
    </AdminLayout>
</template>

<script setup lang="ts">
import AdminLayout from '@/layouts/AdminLayout.vue';
import { Link } from '@inertiajs/vue3';
import axios from 'axios';
import {
    AlertCircle,
    AlertTriangle,
    BookOpen,
    Brain,
    Check,
    CheckCheck,
    CheckCircle,
    CheckCircle2,
    CheckSquare,
    ChevronLeft,
    FileText,
    Layers,
    Lightbulb,
    ListChecks,
    Loader2,
    RefreshCw,
    Search,
    Shapes,
    Upload,
    XCircle,
} from 'lucide-vue-next';
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue';
import { route } from 'ziggy-js';

interface CourseStats {
    domains: number;
    topics: number;
    questions_total: number;
    questions_published: number;
    questions_draft: number;
}

interface CourseListItem {
    id: number;
    vendor_id?: number;
    name: string;
    code?: string;
    slug: string;
    vendor?: { id: number; name: string; code?: string };
    stats?: CourseStats;
}

const props = defineProps<{
    courses: CourseListItem[];
    initialCourseId?: number | null;
}>();

const selectedCourseId = ref<number | null>(props.initialCourseId || null);
const sheetNameInput = ref<string>('');
const activeTab = ref<string>('questions');
const comparisonData = ref<any>(null);
const loading = ref<boolean>(false);
const errorMessage = ref<string>('');

// SSE Real-time Sync State
const showSyncModal = ref<boolean>(false);
const syncType = ref<'curriculum' | 'questions'>('curriculum');
const syncStatus = ref<'idle' | 'queued' | 'processing' | 'done' | 'failed' | 'timed_out'>('idle');
const syncProgress = ref<number>(0);
const syncMessage = ref<string>('');
const syncLogs = ref<string[]>([]);
const syncErrors = ref<string[]>([]);
const syncSummary = ref<any>(null);
const importId = ref<string>('');
let eventSource: EventSource | null = null;
let pollInterval: ReturnType<typeof setInterval> | null = null;
let lastSyncTabs: string[] | null = null;
let lastProgressTime = 0;

const selectedCourse = computed(() => {
    if (!selectedCourseId.value) return null;
    return props.courses.find((c) => c.id === selectedCourseId.value) || null;
});

const availableTabs = computed(() => {
    const base = ['questions', 'domains', 'objectives'];
    if ((comparisonData.value?.db?.lessons?.count || 0) > 0 || (getSheetRowCount('Lessons') || 0) > 0) {
        base.push('lessons');
    }
    base.push('topics');
    if ((comparisonData.value?.db?.concepts?.count || 0) > 0 || (getSheetRowCount('Concepts') || 0) > 0) {
        base.push('concepts');
    }
    if ((comparisonData.value?.db?.supporting_tasks?.count || 0) > 0 || getSupportingTasksSheetTab()) {
        base.push('supporting_tasks');
    }
    return base;
});

const getSupportingTasksSheetTab = () => {
    const tabs = comparisonData.value?.sheet?.tabs;
    if (!tabs) return null;
    if (tabs['Supporting Tasks'] && (tabs['Supporting Tasks'].row_count || 0) > 0) {
        return { name: 'Supporting Tasks', ...tabs['Supporting Tasks'] };
    }
    if (tabs['Supporting Task'] && (tabs['Supporting Task'].row_count || 0) > 0) {
        return { name: 'Supporting Task', ...tabs['Supporting Task'] };
    }
    if (tabs['Tasks'] && (tabs['Tasks'].row_count || 0) > 0) {
        return { name: 'Tasks', ...tabs['Tasks'] };
    }
    return null;
};

const isAllSkipped = computed(() => {
    if (syncStatus.value !== 'done' || syncErrors.value.length > 0 || !syncSummary.value) return false;
    const created = Number(syncSummary.value.created || 0);
    const updated = Number(syncSummary.value.updated || 0);
    const skipped = Number(syncSummary.value.skipped || 0);
    const processed = Number(syncSummary.value.processed || syncSummary.value.total || 0);
    return created === 0 && updated === 0 && (skipped > 0 || processed > 0);
});

const syncModalTitle = computed(() => {
    if (syncStatus.value === 'queued') return 'Sync Queued...';
    if (syncStatus.value === 'processing') return 'Synchronizing with Google Sheets...';
    if (syncStatus.value === 'failed') return 'Sync Failed';
    if (syncStatus.value === 'timed_out') return 'Sync Timed Out';
    if (syncStatus.value === 'done') {
        if (syncErrors.value.length > 0) return 'Sync Completed with Errors';
        if (isAllSkipped.value) return 'Already Up to Date (No Changes Needed)';
        return 'Sync Successfully Completed!';
    }
    return 'Synchronization';
});

const onCourseChange = () => {
    comparisonData.value = null;
    errorMessage.value = '';
    if (selectedCourse.value) {
        sheetNameInput.value = selectedCourse.value.code || selectedCourse.value.slug || '';
    }
};

const selectCourse = (course: CourseListItem) => {
    if (loading.value) return;
    selectedCourseId.value = course.id;
    onCourseChange();
    runComparison(false);
};

onMounted(() => {
    if (props.initialCourseId) {
        selectedCourseId.value = props.initialCourseId;
        onCourseChange();
        runComparison(false);
    }
});

onBeforeUnmount(() => {
    if (eventSource) eventSource.close();
    if (pollInterval) clearInterval(pollInterval);
});

const runComparison = async (forceRefresh = false) => {
    if (!selectedCourseId.value) return;
    loading.value = true;
    errorMessage.value = '';
    if (forceRefresh) {
        comparisonData.value = null;
    }

    try {
        const res = await axios.post(route('admin.sync.courses.run', { course: selectedCourseId.value }), {
            sheet_name: sheetNameInput.value,
            refresh: forceRefresh,
        });
        comparisonData.value = res.data;
    } catch (err: any) {
        errorMessage.value = err.response?.data?.message || err.message || 'An error occurred while fetching comparison data.';
    } finally {
        loading.value = false;
    }
};

const refreshingMcqs = ref(false);
const refreshMcqsData = async () => {
    if (!selectedCourseId.value || refreshingMcqs.value) return;
    refreshingMcqs.value = true;
    try {
        const res = await axios.post(route('admin.sync.courses.run', { course: selectedCourseId.value }), {
            sheet_name: sheetNameInput.value,
            refresh: true,
        });
        if (res.data && comparisonData.value) {
            comparisonData.value.sheet = res.data.sheet;
        } else {
            comparisonData.value = res.data;
        }
    } catch (err: any) {
        errorMessage.value = err.response?.data?.message || err.message || 'An error occurred while refreshing MCQs.';
    } finally {
        refreshingMcqs.value = false;
    }
};

const getSheetRowCount = (tabName: string): number | string => {
    if (!comparisonData.value?.sheet?.tabs) return '—';
    const tab = comparisonData.value.sheet.tabs[tabName];
    return tab !== undefined ? tab.row_count : '—';
};

const getStatusBadgeClass = (dbCount: number, sheetCount: number | string): string => {
    if (sheetCount === '—')
        return 'inline-flex items-center rounded-full bg-gray-100 px-2 py-0.5 text-[11px] font-medium text-gray-800 dark:bg-gray-700 dark:text-gray-300';
    const sc = Number(sheetCount);
    if (dbCount === sc)
        return 'inline-flex items-center rounded-full bg-green-100 px-2 py-0.5 text-[11px] font-semibold text-green-800 dark:bg-green-900/50 dark:text-green-300';
    return 'inline-flex items-center rounded-full bg-amber-100 px-2 py-0.5 text-[11px] font-semibold text-amber-800 dark:bg-amber-900/50 dark:text-amber-300';
};

const getStatusText = (dbCount: number, sheetCount: number | string): string => {
    if (sheetCount === '—') return 'No Sheet Tab';
    const sc = Number(sheetCount);
    if (dbCount === sc) return 'In Sync';
    const diff = dbCount - sc;
    return diff > 0 ? `DB +${diff}` : `Sheet +${Math.abs(diff)}`;
};

const getReadyPercentage = (ready: number, total: number): number => {
    if (!total || total <= 0) return 0;
    return Math.round((ready / total) * 100);
};

const getReadinessSegments = (total: number, ready: number, inDb: number) => {
    const safeTotal = Math.max(total, 1);
    const syncedCount = Math.min(inDb, safeTotal);
    const readyToSyncCount = Math.max(0, Math.min(ready, safeTotal) - syncedCount);
    const notReadyCount = Math.max(0, safeTotal - syncedCount - readyToSyncCount);

    const syncedPct = Math.min(100, Math.round((syncedCount / safeTotal) * 100));
    const readyToSyncPct = Math.min(100 - syncedPct, Math.round((readyToSyncCount / safeTotal) * 100));
    const notReadyPct = Math.max(0, 100 - syncedPct - readyToSyncPct);

    return {
        syncedCount,
        readyToSyncCount,
        notReadyCount,
        syncedPct,
        readyToSyncPct,
        notReadyPct,
    };
};

const overallMcqReadiness = computed(() => {
    if (!comparisonData.value?.sheet || !comparisonData.value?.db?.questions) {
        return { syncedCount: 0, readyToSyncCount: 0, notReadyCount: 0, syncedPct: 0, readyToSyncPct: 0, notReadyPct: 0 };
    }
    return getReadinessSegments(
        comparisonData.value.sheet.total_mcqs || 0,
        comparisonData.value.sheet.ready_mcqs || 0,
        comparisonData.value.db.questions.total || 0,
    );
});

const getTabReadiness = (tabName: string) => {
    const tabData = comparisonData.value?.sheet?.tabs?.[tabName];
    if (!tabData) return { syncedCount: 0, readyToSyncCount: 0, notReadyCount: 0, syncedPct: 0, readyToSyncPct: 0, notReadyPct: 0 };
    const total = tabData.row_count || 0;
    const ready = tabData.ready_count ?? total;
    const inDb = tabData.in_db_count || 0;
    return getReadinessSegments(total, ready, inDb);
};

const getTabBadgeCount = (tab: string): number => {
    if (!comparisonData.value?.db) return 0;
    if (tab === 'questions') return comparisonData.value.db.questions.total;
    if (tab === 'domains') return comparisonData.value.db.domains.count;
    if (tab === 'objectives') return comparisonData.value.db.objectives.count;
    if (tab === 'lessons') return comparisonData.value.db.lessons?.count || 0;
    if (tab === 'topics') return comparisonData.value.db.topics.count;
    if (tab === 'concepts') return comparisonData.value.db.concepts?.count || 0;
    if (tab === 'supporting_tasks') return comparisonData.value.db.supporting_tasks?.count || 0;
    return 0;
};

const getQuestionTabs = (tabs: any) => {
    if (!tabs) return {};
    const res: any = {};
    for (const [key, val] of Object.entries(tabs)) {
        if (inQuestionTabs(key)) {
            res[key] = val;
        }
    }
    return res;
};

const availableQuestionTabNames = computed(() => {
    if (comparisonData.value?.sheet?.question_tabs && comparisonData.value.sheet.question_tabs.length > 0) {
        return comparisonData.value.sheet.question_tabs;
    }
    return Object.keys(getQuestionTabs(comparisonData.value?.sheet?.tabs || {}));
});

const missingCurriculumPrerequisites = computed(() => {
    if (!comparisonData.value || !comparisonData.value.sheet?.tabs || !comparisonData.value.db) return [];
    const missing: string[] = [];
    const checks = [
        { name: 'Domains', db: comparisonData.value.db.domains?.count || 0, sheet: getSheetRowCount('Domains') },
        { name: 'Objectives', db: comparisonData.value.db.objectives?.count || 0, sheet: getSheetRowCount('Objectives') },
        { name: 'Topics', db: comparisonData.value.db.topics?.count || 0, sheet: getSheetRowCount('Topics') },
        {
            name: 'Concepts',
            db: comparisonData.value.db.concepts?.mapped_count ?? comparisonData.value.db.concepts?.count ?? 0,
            sheet: getSheetRowCount('Concepts'),
        },
    ];
    for (const item of checks) {
        if (typeof item.sheet === 'number' && item.sheet > 0 && item.db < item.sheet) {
            missing.push(`${item.name} (${item.db}/${item.sheet} in DB)`);
        }
    }
    return missing;
});

const selectedQuestionTabs = ref<string[]>([]);

watch(
    () => availableQuestionTabNames.value,
    (tabs) => {
        if (tabs && tabs.length > 0) {
            if (tabs.includes('MCQs')) {
                selectedQuestionTabs.value = ['MCQs'];
            } else if (tabs.includes('Questions')) {
                selectedQuestionTabs.value = ['Questions'];
            } else {
                selectedQuestionTabs.value = [tabs[0]];
            }
        } else {
            selectedQuestionTabs.value = [];
        }
    },
    { immediate: true },
);

const toggleQuestionTab = (tabName: string) => {
    const idx = selectedQuestionTabs.value.indexOf(tabName);
    if (idx > -1) {
        selectedQuestionTabs.value.splice(idx, 1);
    } else {
        selectedQuestionTabs.value.push(tabName);
    }
};

const selectAllQuestionTabs = () => {
    selectedQuestionTabs.value = [...availableQuestionTabNames.value];
};

const deselectAllQuestionTabs = () => {
    selectedQuestionTabs.value = [];
};

const getSelectedMcqTotal = computed(() => {
    if (!comparisonData.value?.sheet?.tabs) return 0;
    let sum = 0;
    for (const tab of selectedQuestionTabs.value) {
        sum += comparisonData.value.sheet.tabs[tab]?.row_count || 0;
    }
    return sum;
});

const inQuestionTabs = (name: string): boolean => {
    if (comparisonData.value?.sheet?.question_tabs?.includes(name)) return true;
    return name === 'MCQs' || name === 'Questions' || /^D\d+$/i.test(name) || /^Domain\s*\d+/i.test(name) || /^Sec/i.test(name) || /^Mod/i.test(name);
};

const getSheetCell = (tabName: string, rowIndex: number, colIndex: number): string | null => {
    const rows = comparisonData.value?.sheet?.tabs?.[tabName]?.rows;
    if (!rows || !rows[rowIndex]) return null;
    return rows[rowIndex][colIndex] || null;
};

const formatTimestamp = (iso: string): string => {
    if (!iso) return '';
    try {
        return new Date(iso).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', second: '2-digit' });
    } catch {
        return iso;
    }
};

// SSE Modal Handlers

const triggerCurriculumSync = async (tabs?: string[] | Event) => {
    if (!selectedCourse.value || !comparisonData.value?.sheet) return;
    const targetTabs = Array.isArray(tabs) ? tabs : null;
    lastSyncTabs = targetTabs;
    const tabLabel = targetTabs && targetTabs.length > 0 ? ` (${targetTabs.join(', ')})` : '';
    syncType.value = 'curriculum';
    syncStatus.value = 'queued';
    syncProgress.value = 5;
    syncMessage.value = `Queuing curriculum import${tabLabel}...`;
    syncLogs.value = [`[${new Date().toLocaleTimeString()}] Triggering sync for ${comparisonData.value.sheet.sheet_name}${tabLabel}...`];
    syncErrors.value = [];
    syncSummary.value = null;
    showSyncModal.value = true;

    try {
        const payload: any = { sheet_name: comparisonData.value.sheet.sheet_name };
        if (targetTabs && targetTabs.length > 0) {
            payload.tabs = targetTabs;
        }
        const res = await axios.post(route('admin.catalog.courses.sync-from-sheets', selectedCourse.value.slug), payload);
        importId.value = res.data?.importId || '';
        startSSEListening('curriculum');
    } catch (err: any) {
        syncStatus.value = 'failed';
        syncErrors.value = [err.response?.data?.message || 'Failed to start curriculum sync job.'];
    }
};

const triggerQuestionsSync = async () => {
    if (!selectedCourse.value || !comparisonData.value?.sheet) return;
    syncType.value = 'questions';
    syncStatus.value = 'queued';
    syncProgress.value = 5;
    syncMessage.value = 'Queuing MCQs & Questions import...';
    syncLogs.value = [`[${new Date().toLocaleTimeString()}] Triggering question sync for ${comparisonData.value.sheet.sheet_name}...`];
    syncErrors.value = [];
    syncSummary.value = null;
    showSyncModal.value = true;

    try {
        const tabsToSync = selectedQuestionTabs.value.join(',');
        const res = await axios.post(route('admin.content.questions.sync-from-sheets'), {
            spreadsheet_name: comparisonData.value.sheet.sheet_name,
            sheet_name: tabsToSync,
            course_id: selectedCourse.value.id,
        });
        importId.value = res.data?.importId || '';
        startSSEListening('questions');
    } catch (err: any) {
        syncStatus.value = 'failed';
        syncErrors.value = [err.response?.data?.message || 'Failed to start question sync job.'];
    }
};

const retryLastSync = () => {
    if (syncType.value === 'curriculum') {
        triggerCurriculumSync(lastSyncTabs || undefined);
    } else {
        triggerQuestionsSync();
    }
};

const startSSEListening = (type: 'curriculum' | 'questions') => {
    if (eventSource) eventSource.close();
    if (pollInterval) clearInterval(pollInterval);

    if (!selectedCourse.value && type === 'curriculum') return;
    if (!importId.value) return;

    lastProgressTime = Date.now();

    const streamUrl =
        type === 'curriculum' && selectedCourse.value
            ? route('admin.catalog.courses.import-curriculum.stream', [selectedCourse.value.slug, importId.value])
            : route('admin.content.questions.import-stream', [importId.value]);

    eventSource = new EventSource(streamUrl, { withCredentials: true });

    eventSource.addEventListener('progress', (event: MessageEvent) => {
        const payload = JSON.parse(event.data || '{}');
        if (payload.importId && payload.importId !== importId.value) return;
        lastProgressTime = Date.now();
        applySSEPayload(payload, type);
    });

    const pollStatus = async () => {
        if (!importId.value) return;
        const statusUrl =
            type === 'curriculum' && selectedCourse.value
                ? route('admin.catalog.courses.import-curriculum.status', [selectedCourse.value.slug, importId.value])
                : route('admin.content.questions.import-status', [importId.value]);
        try {
            const res = await axios.get(statusUrl);
            if (
                res.data &&
                (res.data.status !== syncStatus.value || res.data.progress !== syncProgress.value || res.data.message !== syncMessage.value)
            ) {
                lastProgressTime = Date.now();
            }
            applySSEPayload(res.data, type);
        } catch {
            // ignore polling errors
        }

        // Watchdog check: 3 minutes (180,000 ms) without progress or status completion
        if (['queued', 'processing'].includes(syncStatus.value) && Date.now() - lastProgressTime > 180000) {
            syncStatus.value = 'timed_out';
            syncErrors.value = [
                'Import Timed Out: No progress or status update received from the server for over 3 minutes. Please verify that the background queue worker (php artisan queue:work) is active and running.',
            ];
            if (eventSource) eventSource.close();
            if (pollInterval) clearInterval(pollInterval);
        }
    };

    // Always poll every 2.5 seconds as a reliable companion to SSE to prevent silent proxy buffering or dropped streams
    pollInterval = setInterval(pollStatus, 2500);

    eventSource.addEventListener('error', () => {
        if (eventSource) eventSource.close();
        // Polling interval continues automatically
    });
};

const applySSEPayload = (data: any, type: 'curriculum' | 'questions') => {
    if (data.status) {
        if (data.status === 'failed') {
            syncStatus.value = 'failed';
        } else {
            syncStatus.value = ['completed', 'completed_with_errors'].includes(data.status) ? 'done' : (data.status as any);
        }
    }
    if (data.progress !== undefined) syncProgress.value = Number(data.progress);
    if (data.message) {
        if (data.message !== syncMessage.value) {
            syncMessage.value = data.message;
            const timestamp = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', second: '2-digit' });
            syncLogs.value.unshift(`[${timestamp}] ${data.message}`);
        }
    }
    if (data.errorMessages && Array.isArray(data.errorMessages)) {
        syncErrors.value = data.errorMessages;
    }
    if (data.data && typeof data.data === 'object') {
        syncSummary.value = data.data;
    } else if (data.created !== undefined || data.processed !== undefined || data.total !== undefined) {
        syncSummary.value = data;
    }
    if (['done', 'failed', 'timed_out'].includes(syncStatus.value)) {
        if (eventSource) eventSource.close();
        if (pollInterval) clearInterval(pollInterval);
        // Refresh the underlying comparison data as soon as the job actually finishes, not
        // only when the modal is closed — otherwise the cards behind the modal keep showing
        // pre-sync numbers (e.g. "0 in DB") until the user happens to dismiss it. Force-bypass
        // the 15-minute sheet cache (runComparison(true)) rather than a soft refresh: the cache
        // stores each tab's in_db_count/ready_count/draft_count snapshot, and those are exactly
        // the numbers that just changed. A soft refresh would keep serving the pre-sync snapshot
        // for up to 15 minutes, e.g. the per-tab "Synced" bars in the MCQ Command Center. The
        // modal is a full-screen overlay while this reloads, so the brief blank state is hidden.
        if (syncStatus.value === 'done') {
            runComparison(true);
        }
    }
};

const closeSyncModal = () => {
    showSyncModal.value = false;
};
</script>
