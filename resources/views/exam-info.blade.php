<x-layout>
    <section class="pt-28 pb-16">
        <div class="max-w-[120rem] mx-auto px-6 sm:px-8 lg:px-12">
            <h1 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-white mb-6">გამოცდა</h1>
            <p class="text-gray-700 dark:text-gray-300 mb-8">ეს არის ახალი გვერდი გამოცდისთვის. აქ შეგიძლიათ განათავსოთ ინფორმაცია ან ღილაკი, რომელიც გადაგიყვანთ საგამოცდო სერვისებზე.</p>

            <div class="flex items-center gap-4">
                <a href="{{ route('pricing') }}" class="inline-flex items-center px-5 py-3 rounded-xl bg-primary-600 hover:bg-primary-700 text-white transition-all duration-200 shadow-lg shadow-primary-500/20 border border-primary-500/20">
                    ნახეთ ფასები
                </a>
                @auth
                    <a href="{{ route('test') }}" class="inline-flex items-center px-5 py-3 rounded-xl bg-white dark:bg-dark-2 hover:bg-gray-50 dark:hover:bg-dark-3 text-gray-700 dark:text-gray-300 transition-all duration-200 shadow-md border border-gray-200 dark:border-gray-700">
                        დაწყება (საგამოცდო სიმულაცია)
                    </a>
                @endauth
            </div>
        </div>
    </section>
</x-layout>


