<script lang="ts">
    import AppHead from '@/components/AppHead.svelte';
    import AppLayout from '@/layouts/AppLayout.svelte';
    import type { BreadcrumbItem } from '@/types';
    import { router, page } from '@inertiajs/svelte';
    import {
        LucidePlus,
        LucidePencil,
        LucideTrash2,
        LucideX,
        Megaphone,
        LayoutGrid,
        LayoutList,
        ImagePlus,
        ArrowLeft,
        Eye,
        Check,
        CloudUpload,
        Settings2,
        MoreHorizontal,
        Type,
        FileText,
        Globe,
    } from 'lucide-svelte';
    import Button from '@/components/ui/button/Button.svelte';
    import Input from '@/components/ui/input/Input.svelte';
    import Label from '@/components/ui/label/Label.svelte';
    import { fade, fly, scale } from 'svelte/transition';
    import { onMount } from 'svelte';

    let editorElement = $state<HTMLElement>();
    let quill: any = null;

    const props = $derived($page.props as any);
    const news = $derived(props.news || []);

    const breadcrumbs: BreadcrumbItem[] = [
        { title: 'Dashboard', href: '/dashboard' },
        { title: 'News & Events', href: '#' },
    ];

    let view = $state('list'); // 'list' or 'editor'
    let editingNews = $state<any>(null);
    let previewImage = $state<string | null>(null);
    let isProcessing = $state(false);
    let formErrors = $state<Record<string, string>>({});

    let formData = $state({
        title: '',
        description: '',
        image: null as File | null,
    });

    function openEditor(item: any = null) {
        if (item) {
            editingNews = item;
            formData.title = item.title;
            formData.description = item.description;
            previewImage = item.image || null;
        } else {
            editingNews = null;
            formData.title = '';
            formData.description = '';
            previewImage = null;
        }
        formData.image = null;
        formErrors = {};
        view = 'editor';
        
        // Initialize Quill if it exists and we've transitioned
        setTimeout(() => {
            if (editorElement && !quill) {
                initQuill();
            } else if (quill) {
                quill.root.innerHTML = formData.description;
            }
        }, 100);
    }

    function initQuill() {
        if (!editorElement || quill || typeof (window as any).Quill === 'undefined') {
            if (typeof (window as any).Quill === 'undefined') {
                setTimeout(initQuill, 100);
            }
            return;
        }
        
        // @ts-ignore
        quill = new Quill(editorElement, {
            theme: 'snow',
            modules: {
                toolbar: {
                    container: [
                        [{ 'header': [1, 2, 3, false] }],
                        ['bold', 'italic', 'underline', 'strike'],
                        [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                        ['link', 'image'],
                        ['clean']
                    ],
                    handlers: {
                        image: imageHandler
                    }
                }
            },
            placeholder: 'Start writing your story...'
        });

        quill.on('text-change', () => {
            formData.description = quill.root.innerHTML;
        });

        if (formData.description) {
            quill.root.innerHTML = formData.description;
        }
    }

    function imageHandler() {
        const input = document.createElement('input');
        input.setAttribute('type', 'file');
        input.setAttribute('accept', 'image/*');
        input.click();

        input.onchange = async () => {
            const file = input.files?.[0];
            if (file) {
                const data = new FormData();
                data.append('image', file);

                try {
                    const response = await fetch('/admin/news/upload-image', {
                        method: 'POST',
                        body: data,
                        headers: {
                            'X-CSRF-TOKEN': (document.querySelector('meta[name="csrf-token"]') as HTMLMetaElement)?.content || ''
                        }
                    });
                    
                    if (!response.ok) throw new Error('Upload failed');
                    
                    const result = await response.json();
                    
                    // Get current selection or default to end of document
                    const range = quill.getSelection() || { index: quill.getLength() };
                    quill.insertEmbed(range.index, 'image', result.url);
                    quill.setSelection(range.index + 1); // Move cursor after image
                } catch (error) {
                    console.error('Image upload failed:', error);
                    alert('Failed to upload image. Please check your connection.');
                }
            }
        };
    }

    function closeEditor() {
        view = 'list';
        editingNews = null;
        formData.title = '';
        formData.description = '';
        formData.image = null;
        formErrors = {};
        previewImage = null;
    }

    function handleImageChange(e: Event) {
        const file = (e.target as HTMLInputElement).files?.[0];
        if (file) {
            formData.image = file;
            const reader = new FileReader();
            reader.onload = (e) => (previewImage = e.target?.result as string);
            reader.readAsDataURL(file);
        }
    }

    function handleSubmit() {
        isProcessing = true;
        
        const url = editingNews 
            ? `/admin/news/${editingNews.id}` 
            : '/admin/news';

        const payload: any = {
            title: formData.title,
            description: formData.description,
        };

        if (formData.image) {
            payload.image = formData.image;
        }

        router.post(url, payload, {
            onSuccess: () => closeEditor(),
            onError: (errors: any) => {
                formErrors = errors;
            },
            onFinish: () => {
                isProcessing = false;
            }
        });
    }

    function deleteNews(id: number) {
        if (confirm('Are you sure you want to delete this news item?')) {
            router.delete(`/admin/news/${id}`);
        }
    }
</script>

<AppHead title="News & Events">
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    <script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>
</AppHead>

<AppLayout {breadcrumbs}>
    {#if view === 'list'}
            <div class="py-12 max-w-6xl mx-auto px-4 sm:px-6" in:fade>
                <div class="flex items-center gap-6 mb-12">
                    <div class="p-4 bg-white border border-gray-100 rounded-3xl shadow-sm">
                        <Megaphone class="h-6 w-6 text-black" />
                    </div>
                    <div class="space-y-1">
                        <h1 class="text-4xl font-black text-gray-900 tracking-tight">News & Events</h1>
                        <p class="text-sm font-bold text-gray-400 uppercase tracking-widest">Manage your blog and announcements</p>
                    </div>
                    <Button onclick={() => openEditor()} class="ml-auto bg-black hover:bg-gray-800 text-white rounded-full px-8 py-6 h-auto font-black shadow-2xl flex gap-2">
                        <LucidePlus class="h-5 w-5" /> Create New Post
                    </Button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    {#each news as item (item.id)}
                        <div class="bg-white border border-gray-100 rounded-[2.5rem] overflow-hidden hover:shadow-2xl hover:-translate-y-1 transition-all group flex flex-col">
                            <div class="relative h-48 overflow-hidden bg-gray-100">
                                {#if item.image}
                                    <img src={item.image} alt={item.title} class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
                                {:else}
                                    <div class="w-full h-full flex items-center justify-center">
                                        <ImagePlus class="h-10 w-10 text-gray-200" />
                                    </div>
                                {/if}
                                <div class="absolute top-4 right-4 flex gap-2">
                                    <button onclick={() => openEditor(item)} class="size-10 bg-white/90 backdrop-blur shadow-lg rounded-full flex items-center justify-center text-gray-600 hover:text-black transition-colors">
                                        <LucidePencil class="h-4 w-4" />
                                    </button>
                                    <button onclick={() => deleteNews(item.id)} class="size-10 bg-white/90 backdrop-blur shadow-lg rounded-full flex items-center justify-center text-gray-600 hover:text-red-500 transition-colors">
                                        <LucideTrash2 class="h-4 w-4" />
                                    </button>
                                </div>
                            </div>
                            <div class="p-8 flex-1 flex flex-col space-y-4">
                                <div class="flex items-center gap-2">
                                    <span class="px-3 py-1 rounded-full bg-blue-50 text-blue-600 text-[10px] font-black uppercase tracking-widest">Published</span>
                                </div>
                                <h3 class="text-xl font-black text-gray-900 line-clamp-2 leading-tight">{item.title}</h3>
                                <p class="text-sm font-bold text-gray-400 line-clamp-3 leading-relaxed flex-1">{item.description}</p>
                                <div class="pt-4 border-t border-gray-50 flex items-center justify-between">
                                    <span class="text-[10px] font-black text-gray-300 uppercase tracking-widest">{new Date().toLocaleDateString('en-IN', { month: 'short', day: 'numeric', year: 'numeric' })}</span>
                                    <button onclick={() => openEditor(item)} class="text-xs font-black text-black flex items-center gap-1 group/btn">
                                        Edit Post <LucidePlus class="h-3 w-3 group-hover/btn:rotate-90 transition-transform" />
                                    </button>
                                </div>
                            </div>
                        </div>
                    {/each}
                    
                    {#if news.length === 0}
                        <div class="col-span-full text-center py-32 bg-white border border-dashed border-gray-200 rounded-[3rem]">
                            <div class="w-24 h-24 bg-gray-50 rounded-full mx-auto flex items-center justify-center mb-8">
                                <FileText class="h-10 w-10 text-gray-300" />
                            </div>
                            <h3 class="text-3xl font-black text-gray-900 mb-3 tracking-tight">No Stories Yet</h3>
                            <p class="text-gray-400 font-bold mb-10 max-w-sm mx-auto">Your blog is looking a bit empty. Start writing your next masterpiece.</p>
                            <Button onclick={() => openEditor()} class="bg-black hover:bg-gray-800 text-white rounded-full px-10 py-6 h-auto font-black shadow-2xl flex gap-3 mx-auto transition-transform hover:scale-105">
                                <LucidePlus class="h-5 w-5" /> Write First Post
                            </Button>
                        </div>
                    {/if}
                </div>
            </div>
        {:else}
            <!-- Full Page Editor View -->
            <div class="fixed inset-0 bg-white z-100 flex flex-col overflow-hidden" in:fly={{ y: 20 }}>
                <!-- Editor Header -->
                <header class="h-20 border-b border-gray-100 px-6 flex items-center justify-between bg-white/80 backdrop-blur-md sticky top-0 z-10">
                    <div class="flex items-center gap-4">
                        <button onclick={closeEditor} class="p-2 hover:bg-gray-100 rounded-full transition-colors">
                            <ArrowLeft class="h-5 w-5" />
                        </button>
                        <div class="h-8 w-px bg-gray-100 mx-2"></div>
                        <span class="text-sm font-black text-gray-400 uppercase tracking-widest">{editingNews ? 'Editing' : 'New Post'}</span>
                    </div>

                    <div class="flex items-center gap-3">
                        <button class="px-4 py-2 text-sm font-bold text-gray-500 hover:text-black transition-colors flex items-center gap-2">
                            <Eye class="h-4 w-4" /> Preview
                        </button>
                <Button 
                    onclick={handleSubmit} 
                    disabled={isProcessing}
                    class="bg-black hover:bg-gray-800 text-white rounded-full px-8 py-3 h-auto font-black shadow-xl flex gap-2 transition-all hover:scale-105 active:scale-95"
                >
                    {#if isProcessing}
                        <CloudUpload class="h-4 w-4 animate-bounce" /> Saving...
                    {:else}
                        <Check class="h-4 w-4" /> {editingNews ? 'Update Post' : 'Publish'}
                    {/if}
                </Button>
                <button class="p-2 hover:bg-gray-100 rounded-full transition-colors">
                    <MoreHorizontal class="h-5 w-5" />
                </button>
            </div>
        </header>

        <div class="flex-1 flex overflow-hidden">
            <!-- Main Content Area -->
            <main class="flex-1 overflow-y-auto px-6 py-12 md:py-24 scroll-smooth">
                <div class="max-w-3xl mx-auto space-y-12">
                    <!-- Title Input -->
                    <div class="group relative">
                        <textarea
                            bind:value={formData.title}
                            placeholder="Enter your title here..."
                            rows="1"
                            class="w-full text-5xl md:text-6xl font-black text-gray-900 border-none outline-none resize-none bg-transparent placeholder:text-gray-100 focus:placeholder:text-gray-200 transition-all leading-tight"
                            oninput={(e: any) => {
                                e.target.style.height = 'auto';
                                e.target.style.height = e.target.scrollHeight + 'px';
                            }}
                        ></textarea>
                        {#if formErrors.title}
                            <p class="text-red-500 text-xs mt-2 font-bold animate-pulse">{formErrors.title}</p>
                        {/if}
                    </div>

                    <!-- Description/Content Area (Rich Text) -->
                    <div class="min-h-[500px] prose prose-xl max-w-none editor-container">
                        <div bind:this={editorElement} class="border-none h-full"></div>
                        {#if formErrors.description}
                            <p class="text-red-500 text-xs mt-2 font-bold">{formErrors.description}</p>
                        {/if}
                    </div>
                </div>
            </main>

            <!-- Sidebar Settings -->
            <aside class="w-80 border-l border-gray-100 bg-white overflow-y-auto hidden xl:block">
                <div class="p-8 space-y-10">
                    <div class="space-y-4">
                        <h4 class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] flex items-center gap-2">
                            <Settings2 class="h-3 w-3" /> Post Settings
                        </h4>
                        
                        <div class="space-y-6">
                            <!-- Featured Image -->
                            <div class="space-y-3">
                                <Label class="text-xs font-black text-gray-900">Featured Image</Label>
                                <div class="relative group aspect-video rounded-4xl bg-gray-50 border-2 border-dashed border-gray-200 overflow-hidden flex items-center justify-center transition-all hover:border-black hover:bg-white">
                                    {#if previewImage}
                                        <img src={previewImage} alt="Preview" class="w-full h-full object-cover group-hover:opacity-50 transition-opacity" />
                                        <div class="absolute inset-0 opacity-0 group-hover:opacity-100 flex items-center justify-center transition-opacity">
                                            <button onclick={() => (previewImage = null, formData.image = null)} class="bg-red-500 text-white p-3 rounded-full shadow-xl">
                                                <LucideTrash2 class="h-5 w-5" />
                                            </button>
                                        </div>
                                    {:else}
                                        <label class="cursor-pointer flex flex-col items-center gap-2">
                                            <ImagePlus class="h-8 w-8 text-gray-300 group-hover:scale-110 transition-transform" />
                                            <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Upload Image</span>
                                            <input type="file" class="hidden" accept="image/*" onchange={handleImageChange} />
                                        </label>
                                    {/if}
                                </div>
                                {#if formErrors.image}
                                    <p class="text-red-500 text-[10px] font-bold">{formErrors.image}</p>
                                {/if}
                            </div>

                                    <!-- Status Selection -->
                                    <div class="space-y-3 pt-6 border-t border-gray-50">
                                        <Label class="text-xs font-black text-gray-900">Visibility</Label>
                                        <div class="flex flex-col gap-2">
                                            <button class="w-full p-4 rounded-2xl bg-black text-white text-left flex items-center justify-between group transition-all">
                                                <div class="flex flex-col">
                                                    <span class="text-xs font-black">Public</span>
                                                    <span class="text-[10px] opacity-60">Visible to everyone</span>
                                                </div>
                                                <Check class="h-4 w-4" />
                                            </button>
                                            <button class="w-full p-4 rounded-2xl border border-gray-100 text-gray-400 hover:text-black hover:border-gray-200 text-left flex items-center justify-between transition-all">
                                                <div class="flex flex-col">
                                                    <span class="text-xs font-black">Draft</span>
                                                    <span class="text-[10px] opacity-60">Only you can see</span>
                                                </div>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </aside>
                </div>
            </div>
    {/if}
</AppLayout>

<style>
    /* Custom scrollbar for better aesthetic */
    :global(::-webkit-scrollbar) {
        width: 6px;
    }
    :global(::-webkit-scrollbar-track) {
        background: transparent;
    }
    :global(::-webkit-scrollbar-thumb) {
        background: #f3f4f6;
        border-radius: 10px;
    }
    :global(::-webkit-scrollbar-thumb:hover) {
        background: #e5e7eb;
    }

    /* Quill Overrides */
    :global(.ql-toolbar.ql-snow) {
        border: none !important;
        background: #f9fafb;
        border-radius: 1.5rem;
        padding: 1rem !important;
        margin-bottom: 2rem;
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        position: sticky;
        top: 0;
        z-index: 5;
    }
    :global(.ql-container.ql-snow) {
        border: none !important;
        font-family: inherit;
        font-size: 1.25rem;
    }
    :global(.ql-editor) {
        padding: 0 !important;
        min-height: 500px;
    }
    :global(.ql-editor.ql-blank::before) {
        left: 0 !important;
        font-style: normal !important;
        color: #e5e7eb !important;
    }
</style>
