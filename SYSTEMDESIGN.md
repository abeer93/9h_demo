# Part 1: System design & architecture (most important)

1. ## How would you structure this Laravel application as it continues to grow?
    - **How would you organise code?**
        - for first enahnce i would recommend simple structure like the following one:
            - app/
                - ├── Http/
                    - ├── Controllers/
                    - ├── Requests/
                    - └── Resources/
                - ├── Services/
                - ├── Jobs/
                - ├── Models/
            - previous structure is simple, clean and commonly used between laravel developers.

        - if the project is much complex and the business is big, i would prefer to modular the project like the following sturcture:
            - app/
                - ├── Domains/
                    - │    ├── Orders/
                    - │    │     ├── OrderController.php
                    - │    │     ├── OrderService.php
                    - │    │     ├── OrderRepository.php
                    - │    │     ├── DTOs/
                    - │    │     └── Actions/
                    - │    ├── Users/
                    - │    ├── Products/
                    - │    └── Clients/
                - ├── Shared/
                    - │    ├── Exceptions/
                    - │    ├── ValueObjects/
                    - │    └── Helpers/
            - this structure collect the businnes of each model/domain in one place
            - make it easy for new developer to join the code
            - 
            - **Note** for the repository layer i usually don't use it with laravel app as laravel elequent is enough.

    - **Where would business logic live?**
        - in action layer (usually called Service layer)

    - **How would you keep the codebase maintainable over time?**
        - clean the code
            - add more layer and specify it's functionality (controller & service & repository & DTO)
            - add utilites if needed
            - add test cases
            - follow code standars (like PSR in PHP)
            - write a full documentation for all features exist 
            - remove usless/unneeded code & deprecated APIs
            - track the system with tools like new relic
            - use patterns for common solution
            - enhance DB strutcre normalize/denormalize/add indexes

2. ## What would you refactor first, and why?
    - **Choose one area (for example: orders, users, integrations, performance-critical logic)**
        - Orders

    - **Explain your priorities and reasoning**
        - **Reasoning** TBH, from my experince while direct work with POs and stackholder they usually care about revenue and numbers for generating reports and that exaclty represented in full process of creating orders.
        - **Priorities** 
            - check the user flow for the order lifcycle
            - collect APIs/services support on lifcycle
            - write brief for every service
            - clean/refactir the apis that have heavy load
            - remove duplicated & deprecated APIs
            - check queries run in transaction to ensure safe creation & update on the data.
            - run some jobs || comands if needed

3. ## How would you approach performance and scalability?
    - **Caching, queues, database considerations, background jobs, etc.**
        - of course all are included in most of systems nowdays:
            - Caching: i usually use it in data that has porpability to change and data has access and every request
            - database considerations: 
                - check tables has big data and add some indexs or add views if needed
                - check big queries and remove any N+1 case 
                - validate before direct insert to avoid multiple insert 
                - use transaction in case of insert/update
            - background jobs: usually used in handling logic that will take time to avoid making api response time too high.
                for example: uploading data from sheet

    - **What would you intentionally not optimise yet?**
        - not sure about this question.


---

# Part 3: Trade-offs & reflection

### 1. What trade-offs did you make while working on this task?
    - concentrate in collecting data about the implemented fllow and doucment it before any enhance
    - pick the most simple & clean structure rather than moving to microservices to save time and avoid over-engineering
### 2. If you had more time, what would you improve next?
    - add testing phase to the development process
    - add logging layer to the system to track important actions
    - 
### 3. What would you deliberately avoid over-engineering at this stage?
    - un-needed abstraction layer
    - some layers like repositories and mapper no need to it in laravel 
### 4. Did you use any AI tools while working on this task? If so, how did they help, and where did you apply your own judgment?
    - No, all my answer from my own experince.