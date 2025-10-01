# Quick Stats Button take home test

### Time taken: ~4 hours (~4 hours given)

## How the solution works
A `View Quick Stats` button has been implemented in the footer of all admin pages.

The entire feature was built using `Vue.js`, with the exception of injecting the button using the `Template.pageFooter` hook in `PHP` and some `TypeScript` code to mount the feature to the footer.

When the button is clicked, a modal appears which shows logged-in users a quick summary of four important metrics (live visitor data) for a specific website (total visits, total actions, number of visitors, visitors converted).

This modal can be accessed from anywhere in the application, as long as the user is logged in (including "anonymous" users).

## Key architectural and design decisions
### Architectural decisions
None; however I decided to use JavaScript's native `fetch` method to get the data from the API endpoints I used.

### Design decisions
* To make each metric easy for a user to see, I added a light gray background and an appropriate icon for each metric, with the background opacity increasing and the mouse cursor changing to a pointer cursor when hovering over a specific metric.

## Setup or configuration requirements
No extra dependencies or packages need to be installed. However, to get this plugin working on your local instance, follow the instructions below:

Follow the `ddev` setup instructions at `.ddev\README.md`.

To activate the plugin, run the following command:
```bash
ddev matomo:console plugin:activate QuickStats
```

(Optional) Run the following commands to generate site visits:
```bash
ddev matomo:console plugin:activate VisitorGenerator
ddev matomo:console visitorgenerator:generate-visits
```
**Note:** the first command is only required if the plugin is not activated; the second command requires 1 (the site ID) to be entered into the console later.

**Important:** the way the plugin is currently coded requires the `anonymous` user to have `View` access to the site for the data from the API response(s) to be returned; otherwise, no visitor data will be returned, even when logged in as a `superuser`.

If editing this plugin, run the following command to build Vue modules for it in real time:
```bash
ddev matomo:console vue:build QuickStats --watch
```

## What I would improve or extend if I had more time
### Test coverage

1. Add test coverage (see the next section for more details).

### Accessibility / UI/UX

2. Add options within the modal to allow users to choose a different site ID and custom time period (e.g. 240 minutes).
3. Show translated versions of any English strings if viewing the modal in non-English languages.
4. Add a `Refresh` button to the modal, to allow updated data to be fetched, rather than forcing the user to close the modal and re-open it to achieve the same result.

### Architectural

5. If fetching the live visitor data fails the first time, allow the user to try again (via clicking a button) up to four more times, with exponential backoff.

## Testing considerations
### What I would test / add in production
I would add the following types of tests:
- UI screenshot tests, following the [Matomo documentation](https://developer.matomo.org/guides/tests-ui#creating-a-ui-test) as a guide.
- A unit test, to test the logic of the setup function for my `QuickStatsModal`, in particular if the variables are set correctly depending on the API responses.
- End-to-end testing, to test some user flows (e.g. on the `Login` module, and one or two other modules which are only accessible to logged in users) and verify if the `View Quick Stats` button and the modal appear as expected.

### Where those tests would go in the codebase
I would put these tests inside dedicated folders within the `tests` folder where my `QuickStats` plugin is located.

- For UI tests, this is done automatically when creating them via the console command `ddev matomo:console generate:test --testtype ui`.
- Unit tests would go in `tests/unit`
- End-to-end (E2E) tests would go in `tests/end-to-end`.

### Any tooling or patterns I would use
**Tooling**

- I would use common testing tools such as `Cypress` or `Playwright` for any JavaScript-based tests, and `PHPUnit` for unit testing any `PHP` code.

**Patterns**

- `Arrange-Act-Assert`, where I would set up all variables and objects first `(Arrange)`, then call the appropriate functions (if it's a unit test) or trigger an event (if it's an E2E test) `(Act)`, and finally assert the action produces the expected result `(Assert)`.
- `Given-When-Then`, where the test scenario is written in easy-to-understand plain language, explaining the context behind the test `(Given)`, what the user wants to achieve `(When)`, and what the expected result should be `(Then)`.
- I would also consider mocking test data, if required.
