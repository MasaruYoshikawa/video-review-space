<section class="w-full">


    <div class="max-w-full mx-auto sm:px-6 lg:px-8">

        <div class="sm:p-2 bg-white shadow sm:rounded-lg">

                <div class="flow-root">
                    <div class="mt-8 overflow-x-auto">
                        <div class="max-w-xl">
                            <form method="POST" wire:submit="sendInquiry" role="form" enctype="multipart/form-data">
                                @csrf
                                @include('livewire.inquiry.form')
                            </form>
                        </div>
                    </div>
                </div>

        </div>
    </div>

</section>
